import type { ApiLandGreenhousesGetCollectionData } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useTeraApi } from '../../../client/useTeraApi';
import { landGreenhouseKeys } from '../queryKeys';
import { mapToModel, type Member } from './mapToModel';

/** The API's own filters of the list, the land's id among them. */
export type LandGreenhouseFilters = ApiLandGreenhousesGetCollectionData['query'];

/**
 * A page of a land's greenhouses, `GET /api/land_greenhouses?land=`, with the API's own filters.
 * The query waits for them (undefined while the land is not known), and fetches again whenever
 * they change.
 */
export function useGetLandGreenhouses(
  filters: MaybeRefOrGetter<LandGreenhouseFilters | undefined>,
  options: ApiQueryOptions<Collection<Member>> = {},
) {
  const { api } = useTeraApi();
  const { enabled = true, ...queryOptions } = options;

  return useQuery<Collection<Member>, Error, Collection<Member>, QueryKey>({
    queryKey: computed(() => landGreenhouseKeys.list(toValue(filters))),
    ...queryOptions,
    enabled: computed(() => Boolean(toValue(filters)) && toValue(enabled)),
    async queryFn() {
      const query = toValue(filters);
      if (!query) {
        throw new Error('useGetLandGreenhouses: there is no land to fetch the greenhouses of yet.');
      }
      const { data } = await api.apiLandGreenhousesGetCollection({ query, throwOnError: true });
      return mapToModel(data);
    },
  });
}
