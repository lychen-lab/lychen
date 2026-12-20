import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { cacheChanged, refetchOnConflict } from '../upkeep';
import { mapToModel, type Model } from './mapToModel';

/**
 * Withdraws a contact the user asked for, requested or accepted, `PATCH /api/area_matches/{uuid}/cancel`, given its id, and resolves with it, now
 * cancelled. The requester only: the owner gets a 404. A contact no longer in a place that allows it is a 409. By default, it then
 * caches the answer and refetches the lists; after a 404 or a 409, it refetches both.
 */
export function useCancelAreaMatch(options: ApiMutationOptions<Model, string> = {}) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (model) => cacheChanged(queryClient, model),
    onError: (error, id) => refetchOnConflict(queryClient, error, id),
    ...options,
    async mutationFn(id: string) {
      const { data } = await api.apiAreaMatchesUuidcancelPatch({
        path: { uuid: id },
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
