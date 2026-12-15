import type { ApiAreaProposalsUuidpublishPatchResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { QueryClient, VueQueryPlugin } from '@tanstack/vue-query';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import { createApp, effectScope } from 'vue';
import { mapToModel as mapPublished } from './publish-area-proposal/mapToModel';
import { isAlreadyModerated, usePublishAreaProposal } from './publish-area-proposal';
import { mapToModel as mapRejected } from './reject-area-proposal/mapToModel';
import { mapToRequest } from './reject-area-proposal/mapToRequest';
import { useRejectAreaProposal } from './reject-area-proposal';
import { areaProposalKeys } from './queryKeys';

const api = vi.hoisted(() => ({
  apiAreaProposalsUuidpublishPatch: vi.fn(),
  apiAreaProposalsUuidrejectPatch: vi.fn(),
}));
vi.mock('../../client/useEspaceApi', () => ({ useEspaceApi: () => ({ api }) }));

const UUID = '0193b7c2-0000-7000-8000-000000000001';

function proposal(
  overrides: Partial<ApiAreaProposalsUuidpublishPatchResponse> = {},
): ApiAreaProposalsUuidpublishPatchResponse {
  return {
    '@id': `/api/area_proposals/${UUID}`,
    '@type': 'AreaProposal',
    uuid: UUID,
    title: 'Verger partagé',
    description: 'Un verger de 12 pommiers.',
    surfaceTotal: 1200,
    surfaceToShare: 400,
    city: 'Annecy',
    altitude: 450,
    place: 'published',
    activities: ['fruit_sharing'],
    proposerFirstName: 'Ada',
    proposerLastName: 'Lovelace',
    createdAt: '2026-12-01T10:00:00+00:00',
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

describe('area proposal moderation mappers', () => {
  it('maps the published proposal to the front model', () => {
    expect(mapPublished(proposal())).toEqual({
      id: UUID,
      title: 'Verger partagé',
      description: 'Un verger de 12 pommiers.',
      surfaceTotal: 1200,
      surfaceToShare: 400,
      city: 'Annecy',
      altitude: 450,
      state: 'published',
      activityCodes: ['fruit_sharing'],
      proposer: { firstName: 'Ada', lastName: 'Lovelace' },
      createdAt: new Date('2026-12-01T10:00:00+00:00'),
      archivedAt: undefined,
    });
  });

  it('keeps the reason of a rejection, and leaves out a state the front does not know', () => {
    const rejected = mapRejected(
      proposal({ place: 'draft', rejectionReason: 'Photos manquantes.' }),
    );
    expect(rejected.state).toBe('draft');
    expect(rejected.rejectionReason).toBe('Photos manquantes.');

    expect(mapRejected(proposal({ place: 'suspended' })).state).toBeUndefined();
  });

  it('sends the reason as the body of the rejection', () => {
    expect(mapToRequest({ id: UUID, input: { rejectionReason: 'Doublon.' } })).toEqual({
      path: { uuid: UUID },
      body: { rejectionReason: 'Doublon.' },
    });
  });
});

describe('usePublishAreaProposal', () => {
  it('publishes the proposal, caches the answer and refetches the lists', async () => {
    api.apiAreaProposalsUuidpublishPatch.mockResolvedValue({ data: proposal() });
    const { queryClient, mutation } = setup(() => usePublishAreaProposal());
    const invalidate = vi.spyOn(queryClient, 'invalidateQueries');

    const published = await mutation.mutateAsync(UUID);

    expect(api.apiAreaProposalsUuidpublishPatch).toHaveBeenCalledWith({
      path: { uuid: UUID },
      throwOnError: true,
    });
    expect(published.state).toBe('published');
    expect(queryClient.getQueryData(areaProposalKeys.detail(UUID))).toEqual(published);
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaProposalKeys.lists() });
  });

  it('rejects with the error of the API, a conflict included', async () => {
    const conflict = new Error('409', { cause: { status: 409 } });
    api.apiAreaProposalsUuidpublishPatch.mockRejectedValue(conflict);
    const { queryClient, mutation } = setup(() => usePublishAreaProposal());
    const invalidate = vi.spyOn(queryClient, 'invalidateQueries');

    await expect(mutation.mutateAsync(UUID)).rejects.toBe(conflict);
    expect(isAlreadyModerated(conflict)).toBe(true);
    // Someone handled it first: what the screen shows of it is stale.
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaProposalKeys.detail(UUID) });
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaProposalKeys.lists() });
  });

  it('leaves the cache alone after any other error', async () => {
    const failure = new Error('500', { cause: { status: 500 } });
    api.apiAreaProposalsUuidpublishPatch.mockRejectedValue(failure);
    const { queryClient, mutation } = setup(() => usePublishAreaProposal());
    const invalidate = vi.spyOn(queryClient, 'invalidateQueries');

    await expect(mutation.mutateAsync(UUID)).rejects.toBe(failure);
    expect(isAlreadyModerated(failure)).toBe(false);
    expect(invalidate).not.toHaveBeenCalled();
  });
});

describe('isAlreadyModerated', () => {
  it('reads a 404 or a 409 as a listing handled in the meantime', () => {
    expect(isAlreadyModerated(new Error('404', { cause: { status: 404 } }))).toBe(true);
    expect(isAlreadyModerated(new Error('409', { cause: { status: 409 } }))).toBe(true);
    expect(isAlreadyModerated(new Error('422', { cause: { status: 422 } }))).toBe(false);
    expect(isAlreadyModerated(new Error('offline'))).toBe(false);
  });
});

describe('useRejectAreaProposal', () => {
  it('sends the proposal back with its reason, caches the draft and refetches the lists', async () => {
    api.apiAreaProposalsUuidrejectPatch.mockResolvedValue({
      data: proposal({ place: 'draft', rejectionReason: 'Doublon.' }),
    });
    const { queryClient, mutation } = setup(() => useRejectAreaProposal());
    const invalidate = vi.spyOn(queryClient, 'invalidateQueries');

    const rejected = await mutation.mutateAsync({
      id: UUID,
      input: { rejectionReason: 'Doublon.' },
    });

    expect(api.apiAreaProposalsUuidrejectPatch).toHaveBeenCalledWith({
      path: { uuid: UUID },
      body: { rejectionReason: 'Doublon.' },
      throwOnError: true,
    });
    expect(rejected).toMatchObject({ state: 'draft', rejectionReason: 'Doublon.' });
    expect(queryClient.getQueryData(areaProposalKeys.detail(UUID))).toEqual(rejected);
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaProposalKeys.lists() });
  });
});
