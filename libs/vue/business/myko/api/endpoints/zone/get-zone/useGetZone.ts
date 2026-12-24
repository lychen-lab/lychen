import type { ApiZonesUuidGetResponse } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useMykoApi } from '../../../client/useMykoApi';
import { zoneKeys } from '../queryKeys';

/**
 * One zone, `GET /api/zones/{uuid}`. The query waits for a uuid, and fetches again whenever it
 * changes.
 */
export function useGetZone(
  uuid: MaybeRefOrGetter<string | null | undefined>,
  options: ApiQueryOptions<ApiZonesUuidGetResponse> = {},
) {
  const { api } = useMykoApi();
  const { enabled = true, ...queryOptions } = options;

  return useQuery<ApiZonesUuidGetResponse, Error, ApiZonesUuidGetResponse, QueryKey>({
    queryKey: computed(() => zoneKeys.detail(toValue(uuid) ?? '')),
    ...queryOptions,
    enabled: computed(() => Boolean(toValue(uuid)) && toValue(enabled)),
    async queryFn() {
      const current = toValue(uuid);
      if (!current) {
        throw new Error('useGetZone: there is no uuid to fetch yet.');
      }
      const { data } = await api.apiZonesUuidGet({
        path: { uuid: current },
        throwOnError: true,
      });
      return data;
    },
  });
}
