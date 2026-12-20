import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { refetchChanged, refetchOnConflict } from '../upkeep';
import { mapToModel, type Model } from './mapToModel';
import { mapToRequest, type UpdateAreaRequestVariables } from './mapToRequest';

/**
 * Changes a draft area request, `PATCH /api/area_requests/{uuid}`, and resolves with it. By
 * default, it then refetches that request, the lists and their counts by state. A request that is
 * no longer a draft is a 409 (`readApiStatus`), after which the request is refetched.
 */
export function useUpdateAreaRequest(
  options: ApiMutationOptions<Model, UpdateAreaRequestVariables> = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { id }) => refetchChanged(queryClient, id),
    onError: (error, { id }) => refetchOnConflict(queryClient, error, id),
    ...options,
    async mutationFn(variables: UpdateAreaRequestVariables) {
      const { data } = await api.apiAreaRequestsUuidPatch({
        ...mapToRequest(variables),
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
