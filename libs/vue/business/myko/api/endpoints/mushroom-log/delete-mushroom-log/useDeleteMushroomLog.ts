import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useMykoApi } from '../../../client/useMykoApi';
import { journalEntryKeys } from '../../journal-entry/queryKeys';
import { mushroomLogKeys } from '../queryKeys';

/**
 * Deletes a mushroom log, `DELETE /api/mushroom_logs/{uuid}`, given its uuid. The API deletes its
 * inoculation, journal and harvests with it: by default, it then drops the log from the cache and
 * refetches the lists of logs and the journal.
 */
export function useDeleteMushroomLog(options: ApiMutationOptions<void, string> = {}) {
  const { api } = useMykoApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, uuid) => {
      // Nothing left to fetch: a refetch would only fail.
      queryClient.removeQueries({ queryKey: mushroomLogKeys.detail(uuid) });
      return Promise.all([
        queryClient.invalidateQueries({ queryKey: mushroomLogKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: journalEntryKeys.lists() }),
      ]);
    },
    ...options,
    async mutationFn(uuid: string) {
      await api.apiMushroomLogsUuidDelete({ path: { uuid }, throwOnError: true });
    },
  });
}
