import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaProposalKeys } from '../queryKeys';
import { isAlreadyModerated } from '../../moderation';
import { mapToModel, type Model } from './mapToModel';

/**
 * Publishes a submitted area proposal, `PATCH /api/area_proposals/{uuid}/publish`, given its id, and
 * resolves with it, now `published`. Moderators only: anyone else gets a 404, and so does a
 * listing they may no longer read; a listing no longer `verification` is a 409. By default,
 * it then caches the answer as the listing and refetches the lists; after a 404 or a 409, it
 * refetches both.
 */
export function usePublishAreaProposal(options: ApiMutationOptions<Model, string> = {}) {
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
    onError: (error, id) =>
      isAlreadyModerated(error)
        ? Promise.all([
            queryClient.invalidateQueries({ queryKey: areaProposalKeys.detail(id) }),
            queryClient.invalidateQueries({ queryKey: areaProposalKeys.lists() }),
          ])
        : undefined,
    ...options,
    async mutationFn(id: string) {
      const { data } = await api.apiAreaProposalsUuidpublishPatch({
        path: { uuid: id },
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
