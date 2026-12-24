import type {
  ApiStrainsGetCollectionData,
  ApiStrainsGetCollectionResponse,
} from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useMykoApi } from '../../../client/useMykoApi';
import { strainKeys } from '../queryKeys';

/**
 * A page of the strains, `GET /api/strains`, with the API's own filters. The query fetches again
 * whenever they change.
 */
export function useGetStrains(
  filters: MaybeRefOrGetter<ApiStrainsGetCollectionData['query']> = {},
  options: ApiQueryOptions<ApiStrainsGetCollectionResponse> = {},
) {
  const { api } = useMykoApi();

  return useQuery<
    ApiStrainsGetCollectionResponse,
    Error,
    ApiStrainsGetCollectionResponse,
    QueryKey
  >({
    queryKey: computed(() => strainKeys.list(toValue(filters))),
    ...options,
    async queryFn() {
      const { data } = await api.apiStrainsGetCollection({
        query: toValue(filters),
        throwOnError: true,
      });
      return data;
    },
  });
}
