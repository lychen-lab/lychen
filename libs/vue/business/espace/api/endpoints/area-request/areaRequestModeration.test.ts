import type { ApiAreaRequestsUuidapprovePatchResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { QueryClient, VueQueryPlugin } from '@tanstack/vue-query';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import { createApp, effectScope } from 'vue';
import { useApproveAreaRequest } from './approve-area-request';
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
    expect(approved.place).toBe('active');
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

    await mutation.mutateAsync({ uuid: UUID, body: { rejectionReason: 'Trop vague.' } });

    expect(api.apiAreaRequestsUuidrejectPatch).toHaveBeenCalledWith({
      path: { uuid: UUID },
      body: { rejectionReason: 'Trop vague.' },
      throwOnError: true,
    });
  });
});
