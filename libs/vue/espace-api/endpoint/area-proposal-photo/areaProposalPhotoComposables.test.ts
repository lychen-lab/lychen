import { QueryClient, VueQueryPlugin } from '@tanstack/vue-query';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import { createApp, effectScope } from 'vue';
import { mapToModel as mapProposal } from '../area-proposal/get-area-proposal/mapToModel';
import { areaProposalKeys } from '../area-proposal/queryKeys';
import { useAddAreaProposalPhoto } from './add-area-proposal-photo';
import { useDeleteAreaProposalPhoto } from './delete-area-proposal-photo';
import { useMoveAreaProposalPhoto } from './move-area-proposal-photo';

const api = vi.hoisted(() => ({
  apiAreaProposalsUuidphotosPost: vi.fn(),
  apiAreaProposalPhotosUuidPatch: vi.fn(),
  apiAreaProposalPhotosUuidDelete: vi.fn(),
}));
vi.mock('../../client/useEspaceApi', () => ({ useEspaceApi: () => ({ api }) }));

const PROPOSAL = '0195d0b4-6e4f-7a1c-9d2e-3f4a5b6c7d8e';
const PHOTO = '0195d0b4-7a00-7b1c-8d2e-3f4a5b6c7d8f';

function run<T>(composable: () => T) {
  const queryClient = new QueryClient({ defaultOptions: { queries: { retry: false } } });
  const app = createApp({}).use(VueQueryPlugin, { queryClient });
  const result = app.runWithContext(() => effectScope().run(composable))!;
  return { queryClient, result };
}

beforeEach(() => {
  vi.clearAllMocks();
});

describe('a proposal’s photos', () => {
  it('are its ready photos, in the order the API gives', () => {
    const proposal = mapProposal({
      '@id': `/api/area_proposals/${PROPOSAL}`,
      '@type': 'AreaProposal',
      uuid: PROPOSAL,
      title: 'Potager',
      description: 'Un grand terrain.',
      photos: [
        { id: 'b', url: 'https://storage.test/b.jpg' },
        { id: 'a', url: 'https://storage.test/a.jpg' },
      ],
    });

    expect(proposal.photos).toEqual([
      { id: 'b', url: 'https://storage.test/b.jpg', state: 'ready' },
      { id: 'a', url: 'https://storage.test/a.jpg', state: 'ready' },
    ]);
  });

  it('are none when the API gives none', () => {
    const proposal = mapProposal({
      '@id': `/api/area_proposals/${PROPOSAL}`,
      '@type': 'AreaProposal',
      uuid: PROPOSAL,
    });

    expect(proposal.photos).toEqual([]);
  });
});

describe('the photo endpoints', () => {
  it('adding a photo gives its upload URL and refetches nothing', async () => {
    api.apiAreaProposalsUuidphotosPost.mockResolvedValue({
      data: {
        '@id': `/api/area_proposal_photos/${PHOTO}`,
        '@type': 'AreaProposalPhoto',
        uuid: PHOTO,
        status: 'pending',
        contentType: 'image/webp',
        size: 1000,
        position: 2,
        uploadUrl: 'https://storage.test/put',
      },
    });
    const { queryClient, result } = run(() => useAddAreaProposalPhoto());
    const invalidate = vi.spyOn(queryClient, 'invalidateQueries');

    const pending = await result.mutateAsync({
      proposalId: PROPOSAL,
      input: { contentType: 'image/webp', size: 1000 },
    });

    expect(pending).toEqual({
      id: PHOTO,
      state: 'pending',
      contentType: 'image/webp',
      size: 1000,
      position: 2,
      url: undefined,
      uploadUrl: 'https://storage.test/put',
    });
    expect(invalidate).not.toHaveBeenCalled();
  });

  it('moving a photo sends its rank and refetches its proposal', async () => {
    api.apiAreaProposalPhotosUuidPatch.mockResolvedValue({
      data: { uuid: PHOTO, status: 'ready', position: 0, url: 'https://storage.test/a.jpg' },
    });
    const { queryClient, result } = run(() => useMoveAreaProposalPhoto());
    const invalidate = vi.spyOn(queryClient, 'invalidateQueries');

    await result.mutateAsync({ id: PHOTO, proposalId: PROPOSAL, position: 0 });

    expect(api.apiAreaProposalPhotosUuidPatch).toHaveBeenCalledWith({
      path: { uuid: PHOTO },
      body: { position: 0 },
      throwOnError: true,
    });
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaProposalKeys.detail(PROPOSAL) });
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaProposalKeys.lists() });
  });

  it('removing a photo refetches its proposal', async () => {
    api.apiAreaProposalPhotosUuidDelete.mockResolvedValue({});
    const { queryClient, result } = run(() => useDeleteAreaProposalPhoto());
    const invalidate = vi.spyOn(queryClient, 'invalidateQueries');

    await result.mutateAsync({ id: PHOTO, proposalId: PROPOSAL });

    expect(api.apiAreaProposalPhotosUuidDelete).toHaveBeenCalledWith({
      path: { uuid: PHOTO },
      throwOnError: true,
    });
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaProposalKeys.detail(PROPOSAL) });
  });
});
