import type { ApiSeedLotsUuidGetResponse } from '@lychen/typescript-flora-api-sdk/generated/flora-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useFloraApi } from '../../../client/useFloraApi';
import { seedLotKeys } from '../queryKeys';

/**
 * One seed lot, `GET /api/seed_lots/{uuid}`. The query waits for a uuid, and fetches again
 * whenever it changes.
 */
export function useGetSeedLot(
  uuid: MaybeRefOrGetter<string | null | undefined>,
  options: ApiQueryOptions<ApiSeedLotsUuidGetResponse> = {},
) {
  const { api } = useFloraApi();
  const { enabled = true, ...queryOptions } = options;

  return useQuery<ApiSeedLotsUuidGetResponse, Error, ApiSeedLotsUuidGetResponse, QueryKey>({
    queryKey: computed(() => seedLotKeys.detail(toValue(uuid) ?? '')),
    ...queryOptions,
    enabled: computed(() => Boolean(toValue(uuid)) && toValue(enabled)),
    async queryFn() {
      const current = toValue(uuid);
      if (!current) {
        throw new Error('useGetSeedLot: there is no uuid to fetch yet.');
      }
      const { data } = await api.apiSeedLotsUuidGet({
        path: { uuid: current },
        throwOnError: true,
      });
      return data;
    },
  });
}
