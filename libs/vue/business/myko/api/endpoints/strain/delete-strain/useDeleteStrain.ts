import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useMykoApi } from '../../../client/useMykoApi';
import { strainKeys } from '../queryKeys';

/**
 * Deletes a strain, `DELETE /api/strains/{uuid}`, given its uuid. By default, it then drops it from the
 * cache and refetches the lists.
 */
export function useDeleteStrain(options: ApiMutationOptions<void, string> = {}) {
  const { api } = useMykoApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, uuid) => {
      // Nothing left to fetch: a refetch would only fail.
      queryClient.removeQueries({ queryKey: strainKeys.detail(uuid) });
      return queryClient.invalidateQueries({ queryKey: strainKeys.lists() });
    },
    ...options,
    async mutationFn(uuid: string) {
      await api.apiStrainsUuidDelete({ path: { uuid }, throwOnError: true });
    },
  });
}
