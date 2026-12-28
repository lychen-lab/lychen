import type {
  ApiAreaProposalsUuidphotosPostData,
  ApiAreaProposalsUuidphotosPostResponse,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';

export interface AddAreaProposalPhotoVariables {
  proposalUuid: string;
  /** What its file will be. */
  body: ApiAreaProposalsUuidphotosPostData['body'];
}

/**
 * Adds a pending photo to a draft area proposal, `POST /api/area_proposals/{uuid}/photos` (owner
 * only), and resolves with it, `uploadUrl` included: the file goes there, then
 * `useConfirmAreaProposalPhoto` shows it. `useUploadAreaProposalPhoto` does all three. A pending
 * photo shows nowhere: nothing to refetch. 10 photos at most, a jpeg, png or webp of 5 MB at most
 * (422); a proposal that is no longer a draft is a 409.
 */
export function useAddAreaProposalPhoto(
  options: ApiMutationOptions<
    ApiAreaProposalsUuidphotosPostResponse,
    AddAreaProposalPhotoVariables
  > = {},
) {
  const { api } = useEspaceApi();

  return useMutation({
    ...options,
    async mutationFn({ proposalUuid, body }: AddAreaProposalPhotoVariables) {
      const { data } = await api.apiAreaProposalsUuidphotosPost({
        path: { uuid: proposalUuid },
        body,
        throwOnError: true,
      });
      return data;
    },
  });
}
