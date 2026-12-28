import type {
  ApiAreaMatchesGetCollectionData,
  ApiAreaMatchesGetCollectionResponse,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaMatchKeys } from '../queryKeys';

export type UseGetAreaMatchesOptions = ApiQueryOptions<ApiAreaMatchesGetCollectionResponse>;

/**
 * A page of the user's contacts, `GET /api/area_matches`, the latest first: those on their
 * proposals (`role: 'owner'`), those they asked for (`role: 'requester'`), or both.
 */
export function useGetAreaMatches(
  filters: MaybeRefOrGetter<ApiAreaMatchesGetCollectionData['query']> = {},
  options: UseGetAreaMatchesOptions = {},
) {
  const { api } = useEspaceApi();

  return useQuery<
    ApiAreaMatchesGetCollectionResponse,
    Error,
    ApiAreaMatchesGetCollectionResponse,
    QueryKey
  >({
    queryKey: computed(() => areaMatchKeys.list(toValue(filters))),
    ...options,
    async queryFn({ signal }) {
      const { data } = await api.apiAreaMatchesGetCollection({
        query: toValue(filters),
        signal,
        throwOnError: true,
      });
      return data;
    },
  });
}
