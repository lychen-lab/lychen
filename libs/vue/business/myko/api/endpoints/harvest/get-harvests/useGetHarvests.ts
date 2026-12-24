import type {
  ApiHarvestsGetCollectionData,
  ApiHarvestsGetCollectionResponse,
} from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useMykoApi } from '../../../client/useMykoApi';
import { harvestKeys } from '../queryKeys';

/**
 * A page of the harvests, the most recent first, `GET /api/harvests`, with the API's own filters.
 * The query fetches again whenever they change.
 */
export function useGetHarvests(
  filters: MaybeRefOrGetter<ApiHarvestsGetCollectionData['query']> = {},
  options: ApiQueryOptions<ApiHarvestsGetCollectionResponse> = {},
) {
  const { api } = useMykoApi();

  return useQuery<
    ApiHarvestsGetCollectionResponse,
    Error,
    ApiHarvestsGetCollectionResponse,
    QueryKey
  >({
    queryKey: computed(() => harvestKeys.list(toValue(filters))),
    ...options,
    async queryFn() {
      const { data } = await api.apiHarvestsGetCollection({
        query: toValue(filters),
        throwOnError: true,
      });
      return data;
    },
  });
}
