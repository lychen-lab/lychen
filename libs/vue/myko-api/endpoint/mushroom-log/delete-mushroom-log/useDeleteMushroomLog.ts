import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useMykoApi } from '../../../client/useMykoApi';
import { harvestStatKeys } from '../../harvest-stat/queryKeys';
import { journalEntryKeys } from '../../journal-entry/queryKeys';
import { mushroomLogKeys } from '../queryKeys';

/**
 * Deletes a mushroom log, `DELETE /api/mushroom_logs/{uuid}`, given its id. The API deletes its
 * inoculation, journal and harvests with it: by default, it then drops the log from the cache and
 * refetches the lists of logs, the journal and the harvest statistics.
 */
export function useDeleteMushroomLog(options: ApiMutationOptions<void, string> = {}) {
  const { api } = useMykoApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, id) => {
      // Nothing left to fetch: a refetch would only fail.
      queryClient.removeQueries({ queryKey: mushroomLogKeys.detail(id) });
      return Promise.all([
        queryClient.invalidateQueries({ queryKey: mushroomLogKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: journalEntryKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: harvestStatKeys.lists() }),
      ]);
    },
    ...options,
    async mutationFn(id: string) {
      await api.apiMushroomLogsUuidDelete({ path: { uuid: id }, throwOnError: true });
    },
  });
}
