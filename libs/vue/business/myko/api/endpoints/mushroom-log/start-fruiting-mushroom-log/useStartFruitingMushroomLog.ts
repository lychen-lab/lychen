import type { ApiMushroomLogsUuidstartFruitingPatchResponse } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useMykoApi } from '../../../client/useMykoApi';
import { journalEntryKeys } from '../../journal-entry/queryKeys';
import { mushroomLogKeys } from '../queryKeys';

/**
 * Says that a mushroom log fruits, given its uuid: the `start_fruiting` transition of its lifecycle
 * (`PATCH /api/mushroom_logs/{uuid}/start_fruiting`, no body). It resolves with where the log stands,
 * and by default then refetches that log, the lists, and the journal, where the API records it.
 */
export function useStartFruitingMushroomLog(
  options: ApiMutationOptions<ApiMushroomLogsUuidstartFruitingPatchResponse, string> = {},
) {
  const { api } = useMykoApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, uuid) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: mushroomLogKeys.detail(uuid) }),
        queryClient.invalidateQueries({ queryKey: mushroomLogKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: journalEntryKeys.lists() }),
      ]),
    ...options,
    async mutationFn(uuid: string) {
      const { data } = await api.apiMushroomLogsUuidstartFruitingPatch({
        path: { uuid },
        throwOnError: true,
      });
      return data;
    },
  });
}
