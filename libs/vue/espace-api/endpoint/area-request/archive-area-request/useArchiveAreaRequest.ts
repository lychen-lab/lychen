import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { refetchChanged, refetchOnConflict } from '../upkeep';
import { mapToModel, type Model } from './mapToModel';

/**
 * Archives an area request waiting for validation or active, `PATCH
 * /api/area_requests/{uuid}/archive` (owner only), given its id, and resolves with it.
 * By default, it then refetches that request, the lists and their counts by state. A place that
 * does not allow the transition is a 409 (`readApiStatus`), after which the request is refetched.
 */
export function useArchiveAreaRequest(options: ApiMutationOptions<Model, string> = {}) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, id) => refetchChanged(queryClient, id),
    onError: (error, id) => refetchOnConflict(queryClient, error, id),
    ...options,
    async mutationFn(id: string) {
      const { data } = await api.apiAreaRequestsUuidarchivePatch({
        path: { uuid: id },
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
