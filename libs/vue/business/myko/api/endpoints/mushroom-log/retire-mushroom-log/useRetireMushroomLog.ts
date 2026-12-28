import type { ApiMushroomLogsUuidretirePatchResponse } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useMykoApi } from '../../../client/useMykoApi';
import { journalEntryKeys } from '../../journal-entry/queryKeys';
import { mushroomLogKeys } from '../queryKeys';

/**
 * Retires a mushroom log, given its uuid: the `retire` transition of its lifecycle
 * (`PATCH /api/mushroom_logs/{uuid}/retire`, no body). It resolves with where the log stands,
 * and by default then refetches that log, the lists, and the journal, where the API records it.
 */
export function useRetireMushroomLog(
  options: ApiMutationOptions<ApiMushroomLogsUuidretirePatchResponse, string> = {},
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
      const { data } = await api.apiMushroomLogsUuidretirePatch({
        path: { uuid },
        throwOnError: true,
      });
      return data;
    },
  });
}
