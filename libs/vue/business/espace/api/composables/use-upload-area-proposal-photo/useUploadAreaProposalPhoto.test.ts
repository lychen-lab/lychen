import { QueryClient, VueQueryPlugin } from '@tanstack/vue-query';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { createApp, effectScope } from 'vue';
import { areaProposalKeys } from '../../endpoints/area-proposal/queryKeys';
import {
  UnsupportedPhotoTypeError,
  useUploadAreaProposalPhoto,
} from './useUploadAreaProposalPhoto';

const api = vi.hoisted(() => ({
  apiAreaProposalsUuidphotosPost: vi.fn(),
  apiAreaProposalPhotosUuidconfirmPatch: vi.fn(),
  apiAreaProposalPhotosUuidDelete: vi.fn(),
}));
vi.mock('../../client/useEspaceApi', () => ({ useEspaceApi: () => ({ api }) }));

const PROPOSAL = '0195d0b4-6e4f-7a1c-9d2e-3f4a5b6c7d8e';
const PHOTO = '0195d0b4-7a00-7b1c-8d2e-3f4a5b6c7d8f';
const UPLOAD_URL = `https://storage.test/area-proposals/${PROPOSAL}/${PHOTO}.png?X-Amz-Signature=abc`;

function photo(overrides: Record<string, unknown> = {}) {
  return {
    '@id': `/api/area_proposal_photos/${PHOTO}`,
    '@type': 'AreaProposalPhoto',
    uuid: PHOTO,
    status: 'pending',
    contentType: 'image/png',
    size: 4,
    position: 0,
    uploadUrl: UPLOAD_URL,
    ...overrides,
  };
}

function run<T>(composable: () => T) {
  const queryClient = new QueryClient({ defaultOptions: { queries: { retry: false } } });
  const app = createApp({}).use(VueQueryPlugin, { queryClient });
  const result = app.runWithContext(() => effectScope().run(composable))!;
  return { queryClient, result };
}

const fetchMock = vi.fn();

beforeEach(() => {
  vi.clearAllMocks();
  vi.stubGlobal('fetch', fetchMock);
  api.apiAreaProposalsUuidphotosPost.mockResolvedValue({ data: photo() });
  api.apiAreaProposalPhotosUuidconfirmPatch.mockResolvedValue({
    data: photo({ status: 'ready', uploadUrl: undefined, url: 'https://storage.test/one.png' }),
  });
  api.apiAreaProposalPhotosUuidDelete.mockResolvedValue({});
});

afterEach(() => {
  vi.unstubAllGlobals();
});

describe('useUploadAreaProposalPhoto', () => {
  it('adds the photo, PUTs its file to the storage alone, confirms it and refetches the proposal', async () => {
    fetchMock.mockResolvedValue(new Response(null, { status: 200 }));
    const { queryClient, result } = run(() => useUploadAreaProposalPhoto());
    const invalidate = vi.spyOn(queryClient, 'invalidateQueries');
    const file = new File(['abcd'], 'one.png', { type: 'image/png' });

    const ready = await result.mutateAsync({ proposalUuid: PROPOSAL, file });

    expect(api.apiAreaProposalsUuidphotosPost).toHaveBeenCalledWith({
      path: { uuid: PROPOSAL },
      body: { contentType: 'image/png', size: 4 },
      throwOnError: true,
    });
    expect(fetchMock).toHaveBeenCalledWith(UPLOAD_URL, {
      method: 'PUT',
      body: file,
      headers: { 'Content-Type': 'image/png' },
    });
    expect(api.apiAreaProposalPhotosUuidconfirmPatch).toHaveBeenCalledWith({
      path: { uuid: PHOTO },
      throwOnError: true,
    });
    expect(ready).toMatchObject({
      uuid: PHOTO,
      status: 'ready',
      url: 'https://storage.test/one.png',
    });
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaProposalKeys.detail(PROPOSAL) });
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaProposalKeys.lists() });
    expect(api.apiAreaProposalPhotosUuidDelete).not.toHaveBeenCalled();
  });

  it('removes the pending photo when the storage refuses the file', async () => {
    fetchMock.mockResolvedValue(new Response(null, { status: 403, statusText: 'Forbidden' }));
    const { result } = run(() => useUploadAreaProposalPhoto());
    const file = new File(['abcd'], 'one.png', { type: 'image/png' });

    await expect(result.mutateAsync({ proposalUuid: PROPOSAL, file })).rejects.toThrow(
      "The photo's upload failed: 403 Forbidden",
    );

    expect(api.apiAreaProposalPhotosUuidconfirmPatch).not.toHaveBeenCalled();
    expect(api.apiAreaProposalPhotosUuidDelete).toHaveBeenCalledWith({
      path: { uuid: PHOTO },
      throwOnError: true,
    });
  });

  it('removes the pending photo when its check fails, and gives the API’s error', async () => {
    fetchMock.mockResolvedValue(new Response(null, { status: 200 }));
    const unprocessable = new Error('confirm: 422', { cause: { status: 422 } });
    api.apiAreaProposalPhotosUuidconfirmPatch.mockRejectedValue(unprocessable);
    const { result } = run(() => useUploadAreaProposalPhoto());

    await expect(
      result.mutateAsync({
        proposalUuid: PROPOSAL,
        file: new File(['abcd'], 'one.png', { type: 'image/png' }),
      }),
    ).rejects.toBe(unprocessable);
    expect(api.apiAreaProposalPhotosUuidDelete).toHaveBeenCalledOnce();
  });

  it('removes the pending photo when the API gives no URL to upload it to', async () => {
    api.apiAreaProposalsUuidphotosPost.mockResolvedValue({ data: photo({ uploadUrl: null }) });
    const { result } = run(() => useUploadAreaProposalPhoto());

    await expect(
      result.mutateAsync({
        proposalUuid: PROPOSAL,
        file: new File(['abcd'], 'one.png', { type: 'image/png' }),
      }),
    ).rejects.toThrow('no URL');
    expect(fetchMock).not.toHaveBeenCalled();
    expect(api.apiAreaProposalPhotosUuidDelete).toHaveBeenCalledOnce();
  });

  it('sends nothing for a file no photo may be', async () => {
    const { result } = run(() => useUploadAreaProposalPhoto());

    await expect(
      result.mutateAsync({
        proposalUuid: PROPOSAL,
        file: new File(['GIF8'], 'one.gif', { type: 'image/gif' }),
      }),
    ).rejects.toBeInstanceOf(UnsupportedPhotoTypeError);
    expect(api.apiAreaProposalsUuidphotosPost).not.toHaveBeenCalled();
    expect(fetchMock).not.toHaveBeenCalled();
  });
});
