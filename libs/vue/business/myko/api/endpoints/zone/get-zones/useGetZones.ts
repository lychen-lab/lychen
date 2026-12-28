import type {
  ApiZonesGetCollectionData,
  ApiZonesGetCollectionResponse,
} from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useMykoApi } from '../../../client/useMykoApi';
import { zoneKeys } from '../queryKeys';

/**
 * A page of the zones, `GET /api/zones`, with the API's own filters. The query fetches again
 * whenever they change.
 */
export function useGetZones(
  filters: MaybeRefOrGetter<ApiZonesGetCollectionData['query']> = {},
  options: ApiQueryOptions<ApiZonesGetCollectionResponse> = {},
) {
  const { api } = useMykoApi();

  return useQuery<ApiZonesGetCollectionResponse, Error, ApiZonesGetCollectionResponse, QueryKey>({
    queryKey: computed(() => zoneKeys.list(toValue(filters))),
    ...options,
    async queryFn() {
      const { data } = await api.apiZonesGetCollection({
        query: toValue(filters),
        throwOnError: true,
      });
      return data;
    },
  });
}
