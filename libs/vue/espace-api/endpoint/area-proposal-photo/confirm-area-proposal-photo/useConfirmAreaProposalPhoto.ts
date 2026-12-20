import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { refetchProposal } from '../upkeep';
import { mapToModel, type Model } from './mapToModel';

export interface Variables {
  id: string;
  /** Its proposal, which the confirmation makes stale. */
  proposalId: string;
}

/**
 * Has the API check the file uploaded for a pending photo and show it,
 * `PATCH /api/area_proposal_photos/{uuid}/confirm`, and resolves with the ready photo. No file yet
 * is a 409; a file other than the one announced is removed, and a 422. By default, it then
 * refetches the proposal and the lists.
 */
export function useConfirmAreaProposalPhoto(options: ApiMutationOptions<Model, Variables> = {}) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { proposalId }) => refetchProposal(queryClient, proposalId),
    ...options,
    async mutationFn({ id }: Variables) {
      const { data } = await api.apiAreaProposalPhotosUuidconfirmPatch({
        path: { uuid: id },
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
