import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landTaskKeys } from '../queryKeys';
import { mapToModel, type Model } from './mapToModel';
import { mapToRequest, type UpdateLandTaskVariables } from './mapToRequest';

/**
 * Changes a task of a land, `PATCH /api/land_tasks/{uuid}`, and resolves with it. By default, it
 * then refetches that task and the lists.
 */
export function useUpdateLandTask(
  options: ApiMutationOptions<Model, UpdateLandTaskVariables> = {},
) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { id }) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: landTaskKeys.detail(id) }),
        queryClient.invalidateQueries({ queryKey: landTaskKeys.lists() }),
      ]),
    ...options,
    async mutationFn(variables: UpdateLandTaskVariables) {
      const { data } = await api.apiLandTasksUuidPatch({
        ...mapToRequest(variables),
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
