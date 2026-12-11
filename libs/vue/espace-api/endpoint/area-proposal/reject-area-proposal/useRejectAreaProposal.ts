import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { refetchChanged, refetchOnConflict } from '../upkeep';
import { mapToModel, type Model } from './mapToModel';
import { mapToRequest, type RejectAreaProposalVariables } from './mapToRequest';

/**
 * Sends an area proposal waiting for verification back to its owner as a draft, with the reason,
 * `PATCH /api/area_proposals/{uuid}/reject` (moderators only), and resolves with it. A reason left
 * blank is a 422 (`readApiFieldErrors`). By default, it then refetches that proposal, the lists and
 * their counts by state. A place that does not allow the transition is a 409 (`readApiStatus`),
 * after which the proposal is refetched.
 */
export function useRejectAreaProposal(
  options: ApiMutationOptions<Model, RejectAreaProposalVariables> = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { id }) => refetchChanged(queryClient, id),
    onError: (error, { id }) => refetchOnConflict(queryClient, error, id),
    ...options,
    async mutationFn(variables: RejectAreaProposalVariables) {
      const { data } = await api.apiAreaProposalsUuidrejectPatch({
        ...mapToRequest(variables),
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
