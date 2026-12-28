import type {
  ApiLandAreasGetCollectionData,
  ApiLandAreasGetCollectionResponse,
} from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useTeraApi } from '../../../client/useTeraApi';
import { landAreaKeys } from '../queryKeys';

/** The API's own filters of the list, the land's uuid among them. */
export type LandAreaFilters = ApiLandAreasGetCollectionData['query'];

/**
 * A page of a land's areas, `GET /api/land_areas?land=`, with the API's own filters. The query
 * waits for them (undefined while the land is not known), and fetches again whenever they change.
 */
export function useGetLandAreas(
  filters: MaybeRefOrGetter<LandAreaFilters | undefined>,
  options: ApiQueryOptions<ApiLandAreasGetCollectionResponse> = {},
) {
  const { api } = useTeraApi();
  const { enabled = true, ...queryOptions } = options;

  return useQuery<
    ApiLandAreasGetCollectionResponse,
    Error,
    ApiLandAreasGetCollectionResponse,
    QueryKey
  >({
    queryKey: computed(() => landAreaKeys.list(toValue(filters))),
    ...queryOptions,
    enabled: computed(() => Boolean(toValue(filters)) && toValue(enabled)),
    async queryFn() {
      const query = toValue(filters);
      if (!query) {
        throw new Error('useGetLandAreas: there is no land to fetch the areas of yet.');
      }
      const { data } = await api.apiLandAreasGetCollection({ query, throwOnError: true });
      return data;
    },
  });
}
