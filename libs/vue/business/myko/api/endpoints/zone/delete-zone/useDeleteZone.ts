import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useMykoApi } from '../../../client/useMykoApi';
import { zoneKeys } from '../queryKeys';

/**
 * Deletes a zone, `DELETE /api/zones/{uuid}`, given its uuid. By default, it then drops it from the
 * cache and refetches the lists.
 */
export function useDeleteZone(options: ApiMutationOptions<void, string> = {}) {
  const { api } = useMykoApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, uuid) => {
      // Nothing left to fetch: a refetch would only fail.
      queryClient.removeQueries({ queryKey: zoneKeys.detail(uuid) });
      return queryClient.invalidateQueries({ queryKey: zoneKeys.lists() });
    },
    ...options,
    async mutationFn(uuid: string) {
      await api.apiZonesUuidDelete({ path: { uuid }, throwOnError: true });
    },
  });
}
