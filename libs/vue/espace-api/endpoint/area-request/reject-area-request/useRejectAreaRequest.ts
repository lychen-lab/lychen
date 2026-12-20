import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaRequestKeys } from '../queryKeys';
import { isAlreadyModerated } from '../../moderation';
import { mapToModel, type Model } from './mapToModel';
import { mapToRequest, type RejectAreaRequestVariables } from './mapToRequest';

/**
 * Sends a submitted area request back to its owner as a draft, with the reason,
 * `PATCH /api/area_requests/{uuid}/reject`, and resolves with it. Moderators only: anyone else
 * gets a 404, and so does a listing they may no longer read; a listing no longer
 * `pending_validation` is a 409, a missing reason a 422. By default, it then caches the answer as
 * the listing and refetches the lists; after a 404 or a 409, it refetches both.
 */
export function useRejectAreaRequest(
  options: ApiMutationOptions<Model, RejectAreaRequestVariables> = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (model) =>
      Promise.all([
        // The answer is the listing as a GET now gives it: no need to ask again (a moderator
        // could not anyway once it is a draft again).
        queryClient.setQueryData(areaRequestKeys.detail(model.id), model),
        // It leaves the moderation queue, and joins the public list or its owner's drafts.
        queryClient.invalidateQueries({ queryKey: areaRequestKeys.lists() }),
      ]),
    // Handled in the meantime: what this screen shows of it is stale.
    onError: (error, { id }) =>
      isAlreadyModerated(error)
        ? Promise.all([
            queryClient.invalidateQueries({ queryKey: areaRequestKeys.detail(id) }),
            queryClient.invalidateQueries({ queryKey: areaRequestKeys.lists() }),
          ])
        : undefined,
    ...options,
    async mutationFn(variables: RejectAreaRequestVariables) {
      const { data } = await api.apiAreaRequestsUuidrejectPatch({
        ...mapToRequest(variables),
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
