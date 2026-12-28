import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { refetchProposal } from '../upkeep';

export interface DeleteAreaProposalPhotoVariables {
  uuid: string;
  proposalUuid: string;
}

/**
 * Removes a photo of a draft area proposal and its file, `DELETE /api/area_proposal_photos/{uuid}`.
 * By default, it then refetches the proposal and the lists.
 */
export function useDeleteAreaProposalPhoto(
  options: ApiMutationOptions<void, DeleteAreaProposalPhotoVariables> = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { proposalUuid }) => refetchProposal(queryClient, proposalUuid),
    ...options,
    async mutationFn({ uuid }: DeleteAreaProposalPhotoVariables) {
      await api.apiAreaProposalPhotosUuidDelete({ path: { uuid }, throwOnError: true });
    },
  });
}
