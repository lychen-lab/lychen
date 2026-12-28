import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landTaskKeys } from '../queryKeys';

/**
 * Deletes a task of a land, `DELETE /api/land_tasks/{uuid}`, given its uuid. By default, it then
 * drops it from the cache and refetches the lists.
 */
export function useDeleteLandTask(options: ApiMutationOptions<void, string> = {}) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, uuid) => {
      // Nothing left to fetch: a refetch would only fail.
      queryClient.removeQueries({ queryKey: landTaskKeys.detail(uuid) });
      return queryClient.invalidateQueries({ queryKey: landTaskKeys.lists() });
    },
    ...options,
    async mutationFn(uuid: string) {
      await api.apiLandTasksUuidDelete({ path: { uuid }, throwOnError: true });
    },
  });
}
