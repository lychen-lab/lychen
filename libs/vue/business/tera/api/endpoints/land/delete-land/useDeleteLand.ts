import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landKeys } from '../queryKeys';

/**
 * Deletes a land, `DELETE /api/lands/{uuid}`, given its uuid. By default, it then drops it
 * from the cache and refetches the lists.
 */
export function useDeleteLand(options: ApiMutationOptions<void, string> = {}) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, uuid) => {
      // Nothing left to fetch: a refetch would only fail.
      queryClient.removeQueries({ queryKey: landKeys.detail(uuid) });
      return queryClient.invalidateQueries({ queryKey: landKeys.lists() });
    },
    ...options,
    async mutationFn(uuid: string) {
      await api.apiLandsUuidDelete({ path: { uuid }, throwOnError: true });
    },
  });
}
