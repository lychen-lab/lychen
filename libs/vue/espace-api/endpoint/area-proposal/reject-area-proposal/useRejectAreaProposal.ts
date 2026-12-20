import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaProposalKeys } from '../queryKeys';
import { isAlreadyModerated } from '../../moderation';
import { mapToModel, type Model } from './mapToModel';
import { mapToRequest, type RejectAreaProposalVariables } from './mapToRequest';

/**
 * Sends a submitted area proposal back to its owner as a draft, with the reason,
 * `PATCH /api/area_proposals/{uuid}/reject`, and resolves with it. Moderators only: anyone else
 * gets a 404, and so does a listing they may no longer read; a listing no longer
 * `verification` is a 409, a missing reason a 422. By default, it then caches the answer as
 * the listing and refetches the lists; after a 404 or a 409, it refetches both.
 */
export function useRejectAreaProposal(
  options: ApiMutationOptions<Model, RejectAreaProposalVariables> = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (model) =>
      Promise.all([
        // The answer is the listing as a GET now gives it: no need to ask again (a moderator
        // could not anyway once it is a draft again).
        queryClient.setQueryData(areaProposalKeys.detail(model.id), model),
        // It leaves the moderation queue, and joins the public list or its owner's drafts.
        queryClient.invalidateQueries({ queryKey: areaProposalKeys.lists() }),
      ]),
    // Handled in the meantime: what this screen shows of it is stale.
    onError: (error, { id }) =>
      isAlreadyModerated(error)
        ? Promise.all([
            queryClient.invalidateQueries({ queryKey: areaProposalKeys.detail(id) }),
            queryClient.invalidateQueries({ queryKey: areaProposalKeys.lists() }),
          ])
        : undefined,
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
