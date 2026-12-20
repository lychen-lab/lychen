import type { AreaProposalPhotoAddInput } from '@lychen/typescript-front-model-business/area/AreaProposalPhoto';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { mapToModel, type Model } from './mapToModel';
import { mapToRequest } from './mapToRequest';

export interface Variables {
  proposalId: string;
  input: AreaProposalPhotoAddInput;
}

/**
 * Adds a pending photo to a draft area proposal, `POST /api/area_proposals/{uuid}/photos` (owner
 * only), and resolves with it, `uploadUrl` included: the file goes there, then
 * `useConfirmAreaProposalPhoto` shows it. `useUploadAreaProposalPhoto` does all three. A pending
 * photo shows nowhere: nothing to refetch. 10 photos at most, a jpeg, png or webp of 5 MB at most
 * (422); a proposal that is no longer a draft is a 409.
 */
export function useAddAreaProposalPhoto(options: ApiMutationOptions<Model, Variables> = {}) {
  const { api } = useEspaceApi();

  return useMutation({
    ...options,
    async mutationFn({ proposalId, input }: Variables) {
      const { data } = await api.apiAreaProposalsUuidphotosPost({
        ...mapToRequest(proposalId, input),
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
