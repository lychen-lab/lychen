import type {
  ApiAreaRequestsGetCollectionData,
  ApiAreaRequestsGetCollectionResponse,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaRequestKeys } from '../queryKeys';

/**
 * A page of the area requests the user may see, `GET /api/area_requests`, with the API's own filters. The
 * query fetches again whenever they change.
 */
export function useGetAreaRequests(
  filters: MaybeRefOrGetter<ApiAreaRequestsGetCollectionData['query']> = {},
  options: ApiQueryOptions<ApiAreaRequestsGetCollectionResponse> = {},
) {
  const { api } = useEspaceApi();

  return useQuery<
    ApiAreaRequestsGetCollectionResponse,
    Error,
    ApiAreaRequestsGetCollectionResponse,
    QueryKey
  >({
    queryKey: computed(() => areaRequestKeys.list(toValue(filters))),
    ...options,
    async queryFn() {
      const { data } = await api.apiAreaRequestsGetCollection({
        query: toValue(filters),
        throwOnError: true,
      });
      return data;
    },
  });
}
