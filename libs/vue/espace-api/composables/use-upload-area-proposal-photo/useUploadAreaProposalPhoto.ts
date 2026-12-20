import { oneOf } from '@lychen/typescript-api-mapping/mapping';
import { AREA_PROPOSAL_PHOTO_CONTENT_TYPE } from '@lychen/typescript-front-model-business/area/AreaProposalPhoto';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation } from '@tanstack/vue-query';
import { useAddAreaProposalPhoto } from '../../endpoint/area-proposal-photo/add-area-proposal-photo';
import {
  type Model,
  useConfirmAreaProposalPhoto,
} from '../../endpoint/area-proposal-photo/confirm-area-proposal-photo';
import { useDeleteAreaProposalPhoto } from '../../endpoint/area-proposal-photo/delete-area-proposal-photo';

export interface Variables {
  proposalId: string;
  file: File;
}

/** A file whose type no photo may be: nothing was sent. */
export class UnsupportedPhotoTypeError extends Error {
  constructor(readonly type: string) {
    super(`A photo is a jpeg, png or webp, not "${type || 'a file of no type'}".`);
    this.name = 'UnsupportedPhotoTypeError';
  }
}

/**
 * Uploads a photo to a draft area proposal in its three steps, and resolves with the ready photo:
 * adds it (`useAddAreaProposalPhoto`), PUTs the file straight to the storage at its `uploadUrl`,
 * then has the API check it (`useConfirmAreaProposalPhoto`), which refetches the proposal and the
 * lists. The storage gets the file alone, never the API's token. Should the upload or its check
 * fail, the pending photo is removed, so that it takes none of the proposal's ten places, and the
 * error reaches the caller: an API's through `readApiStatus` and `readApiViolations`, the
 * storage's as an `Error` naming its status, a type no photo may be as an
 * `UnsupportedPhotoTypeError`, before any request.
 */
export function useUploadAreaProposalPhoto(options: ApiMutationOptions<Model, Variables> = {}) {
  const add = useAddAreaProposalPhoto();
  const confirm = useConfirmAreaProposalPhoto();
  const remove = useDeleteAreaProposalPhoto({ onSuccess: () => undefined });

  return useMutation({
    ...options,
    async mutationFn({ proposalId, file }: Variables) {
      const contentType = oneOf(AREA_PROPOSAL_PHOTO_CONTENT_TYPE, file.type);
      if (contentType === undefined) {
        throw new UnsupportedPhotoTypeError(file.type);
      }

      const pending = await add.mutateAsync({
        proposalId,
        input: { contentType, size: file.size },
      });
      try {
        await putFile(pending.uploadUrl, file, contentType);
        return await confirm.mutateAsync({ id: pending.id, proposalId });
      } catch (error) {
        await remove.mutateAsync({ id: pending.id, proposalId }).catch(() => undefined);
        throw error;
      }
    },
  });
}

async function putFile(url: string, file: File, contentType: string): Promise<void> {
  const response = await fetch(url, {
    method: 'PUT',
    body: file,
    headers: { 'Content-Type': contentType },
  });
  if (!response.ok) {
    throw new Error(`The photo's upload failed: ${response.status} ${response.statusText}`.trim(), {
      cause: { status: response.status },
    });
  }
}
