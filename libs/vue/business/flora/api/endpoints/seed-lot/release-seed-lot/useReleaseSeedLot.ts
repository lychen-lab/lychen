import type { ApiSeedLotsUuidreleasePatchResponse } from '@lychen/typescript-flora-api-sdk/generated/flora-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useFloraApi } from '../../../client/useFloraApi';
import { seedLotKeys } from '../queryKeys';

/**
 * Releases a reserved seed lot, available again, given its uuid: the `release` transition of its workflow
 * (`PATCH /api/seed_lots/{uuid}/release`, no body). It resolves with the lot, and by default
 * then refetches that lot and the lists: only the lot changes.
 */
export function useReleaseSeedLot(
  options: ApiMutationOptions<ApiSeedLotsUuidreleasePatchResponse, string> = {},
) {
  const { api } = useFloraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, uuid) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: seedLotKeys.detail(uuid) }),
        queryClient.invalidateQueries({ queryKey: seedLotKeys.lists() }),
      ]),
    ...options,
    async mutationFn(uuid: string) {
      const { data } = await api.apiSeedLotsUuidreleasePatch({
        path: { uuid },
        throwOnError: true,
      });
      return data;
    },
  });
}
