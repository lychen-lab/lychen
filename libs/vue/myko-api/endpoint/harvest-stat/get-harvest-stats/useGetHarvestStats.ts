import type { ApiHarvestStatsGetCollectionData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useMykoApi } from '../../../client/useMykoApi';
import { harvestStatKeys } from '../queryKeys';
import { mapToModel, type Member } from './mapToModel';

export type HarvestStatFilters = ApiHarvestStatsGetCollectionData['query'];

/**
 * What the harvests weighed, totalled by one group (`groupBy`) over a period (`from` and `to`),
 * `GET /api/harvest_stats`. The query fetches again whenever they change.
 */
export function useGetHarvestStats(
  filters: MaybeRefOrGetter<HarvestStatFilters>,
  options: ApiQueryOptions<Member[]> = {},
) {
  const { api } = useMykoApi();

  return useQuery<Member[], Error, Member[], QueryKey>({
    queryKey: computed(() => harvestStatKeys.list(toValue(filters))),
    ...options,
    async queryFn() {
      const { data } = await api.apiHarvestStatsGetCollection({
        query: toValue(filters),
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
