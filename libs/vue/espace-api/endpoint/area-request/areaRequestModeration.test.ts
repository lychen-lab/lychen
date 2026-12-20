import type { ApiAreaRequestsUuidapprovePatchResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { QueryClient, VueQueryPlugin } from '@tanstack/vue-query';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import { createApp, effectScope } from 'vue';
import { mapToModel as mapApproved } from './approve-area-request/mapToModel';
import { useApproveAreaRequest } from './approve-area-request';
import { mapToModel as mapMembers } from './get-area-requests/mapToModel';
import { mapToModel as mapRejected } from './reject-area-request/mapToModel';
import { mapToRequest } from './reject-area-request/mapToRequest';
import { useRejectAreaRequest } from './reject-area-request';
import { areaRequestKeys } from './queryKeys';

const api = vi.hoisted(() => ({
  apiAreaRequestsUuidapprovePatch: vi.fn(),
  apiAreaRequestsUuidrejectPatch: vi.fn(),
}));
vi.mock('../../client/useEspaceApi', () => ({ useEspaceApi: () => ({ api }) }));

const UUID = '0193b7c2-0000-7000-8000-000000000002';

function request(
  overrides: Partial<ApiAreaRequestsUuidapprovePatchResponse> = {},
): ApiAreaRequestsUuidapprovePatchResponse {
  return {
    '@id': `/api/area_requests/${UUID}`,
    '@type': 'AreaRequest',
    uuid: UUID,
    title: 'Coin de potager',
    description: 'Je cherche 50 m² pour des légumes.',
    minimalSurfaceRequested: 50,
    city: 'Lyon',
    place: 'active',
    activities: ['gardening'],
    requesterFirstName: 'Grace',
    requesterLastName: 'Hopper',
    createdAt: '2026-12-02T08:30:00+00:00',
    ...overrides,
  };
}

function setup<T>(composable: () => T) {
  const queryClient = new QueryClient();
  const app = createApp({}).use(VueQueryPlugin, { queryClient });
  const mutation = app.runWithContext(() => effectScope().run(composable))!;

  return { queryClient, mutation };
}

beforeEach(() => {
  vi.resetAllMocks();
});

describe('area request moderation mappers', () => {
  it('maps the approved request to the front model', () => {
    expect(mapApproved(request())).toEqual({
      id: UUID,
      title: 'Coin de potager',
      description: 'Je cherche 50 m² pour des légumes.',
      minimalSurfaceRequested: 50,
      city: 'Lyon',
      state: 'active',
      activityCodes: ['gardening'],
      requester: { firstName: 'Grace', lastName: 'Hopper' },
      createdAt: new Date('2026-12-02T08:30:00+00:00'),
      archivedAt: undefined,
    });
  });

  it('keeps the reason of a rejection', () => {
    expect(mapRejected(request({ place: 'draft', rejectionReason: 'Trop vague.' }))).toMatchObject({
      state: 'draft',
      rejectionReason: 'Trop vague.',
    });
  });

  it('gives each member of the queue its submission date', () => {
    const page = mapMembers({
      member: [request({ place: 'pending_validation' })],
      totalItems: 1,
    });
    expect(page.member[0]).toMatchObject({
      state: 'pending_validation',
      createdAt: new Date('2026-12-02T08:30:00+00:00'),
    });
  });

  it('sends the reason as the body of the rejection', () => {
    expect(mapToRequest({ id: UUID, input: { rejectionReason: 'Trop vague.' } })).toEqual({
      path: { uuid: UUID },
      body: { rejectionReason: 'Trop vague.' },
    });
  });
});

describe('useApproveAreaRequest', () => {
  it('approves the request, caches the answer and refetches the lists', async () => {
    api.apiAreaRequestsUuidapprovePatch.mockResolvedValue({ data: request() });
    const { queryClient, mutation } = setup(() => useApproveAreaRequest());
    const invalidate = vi.spyOn(queryClient, 'invalidateQueries');

    const approved = await mutation.mutateAsync(UUID);

    expect(api.apiAreaRequestsUuidapprovePatch).toHaveBeenCalledWith({
      path: { uuid: UUID },
      throwOnError: true,
    });
    expect(approved.state).toBe('active');
    expect(queryClient.getQueryData(areaRequestKeys.detail(UUID))).toEqual(approved);
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaRequestKeys.lists() });
  });
});

describe('useRejectAreaRequest', () => {
  it('sends the request back with its reason', async () => {
    api.apiAreaRequestsUuidrejectPatch.mockResolvedValue({
      data: request({ place: 'draft', rejectionReason: 'Trop vague.' }),
    });
    const { mutation } = setup(() => useRejectAreaRequest());

    await mutation.mutateAsync({ id: UUID, input: { rejectionReason: 'Trop vague.' } });

    expect(api.apiAreaRequestsUuidrejectPatch).toHaveBeenCalledWith({
      path: { uuid: UUID },
      body: { rejectionReason: 'Trop vague.' },
      throwOnError: true,
    });
  });
});
