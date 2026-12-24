import type {
  ApiAreaActivitiesGetCollectionData,
  ApiAreaActivitiesGetCollectionResponse,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaActivityKeys } from '../queryKeys';

/**
 * A page of the area activities, `GET /api/area_activities`, with the API's own filters. The
 * query fetches again whenever they change.
 */
export function useGetAreaActivities(
  filters: MaybeRefOrGetter<ApiAreaActivitiesGetCollectionData['query']> = {},
  options: ApiQueryOptions<ApiAreaActivitiesGetCollectionResponse> = {},
) {
  const { api } = useEspaceApi();

  return useQuery<
    ApiAreaActivitiesGetCollectionResponse,
    Error,
    ApiAreaActivitiesGetCollectionResponse,
    QueryKey
  >({
    queryKey: computed(() => areaActivityKeys.list(toValue(filters))),
    ...options,
    async queryFn() {
      const { data } = await api.apiAreaActivitiesGetCollection({
        query: toValue(filters),
        throwOnError: true,
      });
      return data;
    },
  });
}
