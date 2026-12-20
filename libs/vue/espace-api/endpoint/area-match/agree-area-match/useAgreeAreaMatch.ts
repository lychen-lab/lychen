import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaRequestKeys } from '../../area-request/queryKeys';
import { cacheChanged, refetchOnConflict } from '../upkeep';
import { mapToModel, type Model } from './mapToModel';

/**
 * Confirms the agreement of an accepted contact the user asked for, `PATCH /api/area_matches/{uuid}/agree`, given its id, and resolves with it, now
 * agreed; the request it answers is archived. The requester only: the owner gets a 404. A contact no longer in a place that allows it is a 409. By default, it then
 * caches the answer and refetches the lists; after a 404 or a 409, it refetches both.
 */
export function useAgreeAreaMatch(options: ApiMutationOptions<Model, string> = {}) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (model) =>
      Promise.all([
        cacheChanged(queryClient, model),
        // The agreement archives the request it answers.
        model.requestId
          ? queryClient.invalidateQueries({ queryKey: areaRequestKeys.detail(model.requestId) })
          : undefined,
        model.requestId
          ? queryClient.invalidateQueries({ queryKey: areaRequestKeys.lists() })
          : undefined,
      ]),
    onError: (error, id) => refetchOnConflict(queryClient, error, id),
    ...options,
    async mutationFn(id: string) {
      const { data } = await api.apiAreaMatchesUuidagreePatch({
        path: { uuid: id },
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
