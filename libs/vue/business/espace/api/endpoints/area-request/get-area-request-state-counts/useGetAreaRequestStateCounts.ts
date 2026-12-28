import type {
  ApiAreaRequestsplaceCountsGetData,
  ApiAreaRequestsplaceCountsGetResponse,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaRequestKeys } from '../queryKeys';

/** The list's filters, but the state: every state is counted. */
export type AreaRequestStateCountsFilters = ApiAreaRequestsplaceCountsGetData['query'];

/**
 * How many of the area requests the user may see stand in each state, under a list's filters,
 * `GET /api/area_requests/place_counts`: the counts of the list's tabs. The query fetches again
 * whenever the filters change, and whenever the lists do. The API does not publish the requests
 * on Mercure yet: the counts cannot be live.
 */
export function useGetAreaRequestStateCounts(
  filters: MaybeRefOrGetter<AreaRequestStateCountsFilters> = {},
  options: ApiQueryOptions<ApiAreaRequestsplaceCountsGetResponse> = {},
) {
  const { api } = useEspaceApi();

  return useQuery<
    ApiAreaRequestsplaceCountsGetResponse,
    Error,
    ApiAreaRequestsplaceCountsGetResponse,
    QueryKey
  >({
    queryKey: computed(() => areaRequestKeys.stateCounts(toValue(filters))),
    ...options,
    async queryFn() {
      const { data } = await api.apiAreaRequestsplaceCountsGet({
        query: toValue(filters),
        throwOnError: true,
      });
      return data;
    },
  });
}
