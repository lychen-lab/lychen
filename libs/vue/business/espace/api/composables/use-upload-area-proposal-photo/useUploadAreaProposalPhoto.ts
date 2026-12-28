import type {
  ApiAreaProposalPhotosUuidconfirmPatchResponse,
  ApiAreaProposalsUuidphotosPostData,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation } from '@tanstack/vue-query';
import { useAddAreaProposalPhoto } from '../../endpoints/area-proposal-photo/add-area-proposal-photo';
import { useConfirmAreaProposalPhoto } from '../../endpoints/area-proposal-photo/confirm-area-proposal-photo';
import { useDeleteAreaProposalPhoto } from '../../endpoints/area-proposal-photo/delete-area-proposal-photo';

type PhotoContentType = ApiAreaProposalsUuidphotosPostData['body']['contentType'];

/** The file types a photo may be. */
export const PHOTO_CONTENT_TYPES: readonly PhotoContentType[] = [
  'image/jpeg',
  'image/png',
  'image/webp',
];

export interface UploadAreaProposalPhotoVariables {
  proposalUuid: string;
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
 * then has the API check it and remove its metadata, the GPS position of a phone first
 * (`useConfirmAreaProposalPhoto`), which refetches the proposal and the lists. The storage gets the file alone, never the API's token. Should the upload or its check
 * fail, the pending photo is removed, so that it takes none of the proposal's ten places, and the
 * error reaches the caller: an API's through `readApiStatus` and `readApiViolations`, the
 * storage's as an `Error` naming its status, a type no photo may be as an
 * `UnsupportedPhotoTypeError`, before any request.
 */
export function useUploadAreaProposalPhoto(
  options: ApiMutationOptions<
    ApiAreaProposalPhotosUuidconfirmPatchResponse,
    UploadAreaProposalPhotoVariables
  > = {},
) {
  const add = useAddAreaProposalPhoto();
  const confirm = useConfirmAreaProposalPhoto();
  const remove = useDeleteAreaProposalPhoto({ onSuccess: () => undefined });

  return useMutation({
    ...options,
    async mutationFn({ proposalUuid, file }: UploadAreaProposalPhotoVariables) {
      const contentType = PHOTO_CONTENT_TYPES.find((type) => type === file.type);
      if (contentType === undefined) {
        throw new UnsupportedPhotoTypeError(file.type);
      }

      const pending = await add.mutateAsync({
        proposalUuid,
        body: { contentType, size: file.size },
      });
      try {
        await putFile(pending.uploadUrl, file, contentType);
        return await confirm.mutateAsync({ uuid: pending.uuid, proposalUuid });
      } catch (error) {
        await remove.mutateAsync({ uuid: pending.uuid, proposalUuid }).catch(() => undefined);
        throw error;
      }
    },
  });
}

async function putFile(
  url: string | null | undefined,
  file: File,
  contentType: PhotoContentType,
): Promise<void> {
  if (!url) {
    throw new Error('The API gave no URL to upload the photo to.');
  }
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
