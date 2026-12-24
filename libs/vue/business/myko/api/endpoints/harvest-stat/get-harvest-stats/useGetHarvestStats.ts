import type {
  ApiHarvestStatsGetCollectionData,
  ApiHarvestStatsGetCollectionResponse,
} from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useMykoApi } from '../../../client/useMykoApi';
import { harvestStatKeys } from '../queryKeys';

export type HarvestStatFilters = ApiHarvestStatsGetCollectionData['query'];

/**
 * What the harvests weighed, totalled by one group (`groupBy`) over a period (`from` and `to`),
 * `GET /api/harvest_stats`. The query fetches again whenever they change.
 */
export function useGetHarvestStats(
  filters: MaybeRefOrGetter<HarvestStatFilters>,
  options: ApiQueryOptions<ApiHarvestStatsGetCollectionResponse> = {},
) {
  const { api } = useMykoApi();

  return useQuery<
    ApiHarvestStatsGetCollectionResponse,
    Error,
    ApiHarvestStatsGetCollectionResponse,
    QueryKey
  >({
    queryKey: computed(() => harvestStatKeys.list(toValue(filters))),
    ...options,
    async queryFn() {
      const { data } = await api.apiHarvestStatsGetCollection({
        query: toValue(filters),
        throwOnError: true,
      });
      return data;
    },
  });
}
