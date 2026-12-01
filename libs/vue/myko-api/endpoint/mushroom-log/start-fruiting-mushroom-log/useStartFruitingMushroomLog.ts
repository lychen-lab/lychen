import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useMykoApi } from '../../../client/useMykoApi';
import { journalEntryKeys } from '../../journal-entry/queryKeys';
import { mushroomLogKeys } from '../queryKeys';
import { mapToModel, type Model } from './mapToModel';

/**
 * Says that a mushroom log fruits, given its id: the `start_fruiting` transition of its lifecycle
 * (`PATCH /api/mushroom_logs/{uuid}/start_fruiting`, no body). It resolves with where the log stands,
 * and by default then refetches that log, the lists, and the journal, where the API records it.
 */
export function useStartFruitingMushroomLog(options: ApiMutationOptions<Model, string> = {}) {
  const { api } = useMykoApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, id) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: mushroomLogKeys.detail(id) }),
        queryClient.invalidateQueries({ queryKey: mushroomLogKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: journalEntryKeys.lists() }),
      ]),
    ...options,
    async mutationFn(id: string) {
      const { data } = await api.apiMushroomLogsUuidstartFruitingPatch({
        path: { uuid: id },
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
