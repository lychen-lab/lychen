import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import type { ApiAreaRequestsGetCollectionData } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiInfiniteQueryOptions } from '@lychen/vue-api-query/options';
import type { InfiniteFilters } from '@lychen/vue-api-query/queryKeys';
import { useInfiniteQuery, type InfiniteData, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaRequestKeys } from '../queryKeys';
import { mapToModel, type Member } from './mapToModel';

export type UseGetInfiniteAreaRequestsOptions = ApiInfiniteQueryOptions<Collection<Member>>;

/**
 * The area requests the user may see, `GET /api/area_requests`, page after page. It starts
 * over from the first page whenever the filters change. The API does not publish the requests
 * on Mercure yet: the list cannot be live.
 */
export function useGetInfiniteAreaRequests(
  filters: MaybeRefOrGetter<InfiniteFilters<ApiAreaRequestsGetCollectionData['query']>> = {},
  options: UseGetInfiniteAreaRequestsOptions = {},
) {
  const { api } = useEspaceApi();

  return useInfiniteQuery<
    Collection<Member>,
    Error,
    InfiniteData<Collection<Member>, number>,
    QueryKey,
    number
  >({
    queryKey: computed(() => areaRequestKeys.infiniteList(toValue(filters))),
    ...options,
    initialPageParam: 1,
    // API Platform only gives `next` while there is a next page.
    getNextPageParam: (lastPage, _pages, page) => (lastPage.view?.next ? page + 1 : undefined),
    async queryFn({ pageParam, signal }) {
      const { data } = await api.apiAreaRequestsGetCollection({
        query: { ...toValue(filters), page: pageParam },
        // A refetch asks for the pages one after the other: stop it when the filters change,
        // or its last pages would be fetched with the new ones.
        signal,
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
