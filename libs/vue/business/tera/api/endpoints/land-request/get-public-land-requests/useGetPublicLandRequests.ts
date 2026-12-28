import type {
  ApiLandRequestspublicGetCollectionData,
  ApiLandRequestspublicGetCollectionResponse,
} from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useTeraApi } from '../../../client/useTeraApi';
import { landRequestKeys } from '../queryKeys';

/** The API's own filters of the list. */
export type PublicLandRequestFilters = ApiLandRequestspublicGetCollectionData['query'];

/**
 * A page of the other people's published land requests, `GET /api/land_requests/public`, with
 * the API's own filters. The query fetches again whenever they change.
 */
export function useGetPublicLandRequests(
  filters: MaybeRefOrGetter<PublicLandRequestFilters> = {},
  options: ApiQueryOptions<ApiLandRequestspublicGetCollectionResponse> = {},
) {
  const { api } = useTeraApi();

  return useQuery<
    ApiLandRequestspublicGetCollectionResponse,
    Error,
    ApiLandRequestspublicGetCollectionResponse,
    QueryKey
  >({
    queryKey: computed(() => landRequestKeys.public(toValue(filters))),
    ...options,
    async queryFn() {
      const { data } = await api.apiLandRequestspublicGetCollection({
        query: toValue(filters),
        throwOnError: true,
      });
      return data;
    },
  });
}
