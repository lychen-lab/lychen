import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { refetchProposal } from '../upkeep';

export interface Variables {
  id: string;
  proposalId: string;
}

/**
 * Removes a photo of a draft area proposal and its file, `DELETE /api/area_proposal_photos/{uuid}`.
 * By default, it then refetches the proposal and the lists.
 */
export function useDeleteAreaProposalPhoto(options: ApiMutationOptions<void, Variables> = {}) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { proposalId }) => refetchProposal(queryClient, proposalId),
    ...options,
    async mutationFn({ id }: Variables) {
      await api.apiAreaProposalPhotosUuidDelete({ path: { uuid: id }, throwOnError: true });
    },
  });
}
