import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useMykoApi } from '../../../client/useMykoApi';
import { journalEntryKeys } from '../../journal-entry/queryKeys';
import { mushroomLogKeys } from '../../mushroom-log/queryKeys';

/**
 * Deletes the inoculation of an incubating mushroom log, `DELETE /api/inoculations/{uuid}`, given
 * its id. The API moves the log back to prepared and records it in its journal: by default, it then
 * refetches the logs (the answer does not say which one it was) and the journal.
 */
export function useDeleteInoculation(options: ApiMutationOptions<void, string> = {}) {
  const { api } = useMykoApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: () =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: mushroomLogKeys.all }),
        queryClient.invalidateQueries({ queryKey: journalEntryKeys.lists() }),
      ]),
    ...options,
    async mutationFn(id: string) {
      await api.apiInoculationsUuidDelete({ path: { uuid: id }, throwOnError: true });
    },
  });
}
