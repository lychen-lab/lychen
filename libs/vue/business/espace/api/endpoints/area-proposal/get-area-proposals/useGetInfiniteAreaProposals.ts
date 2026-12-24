import type {
  ApiAreaProposalsGetCollectionData,
  ApiAreaProposalsGetCollectionResponse,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { useLiveInfiniteList } from '@lychen/vue-api-query/mercure/useLiveList';
import type { ApiInfiniteQueryOptions } from '@lychen/vue-api-query/options';
import type { InfiniteFilters } from '@lychen/vue-api-query/queryKeys';
import { useInfiniteQuery, type InfiniteData, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { useEspaceMercure } from '../../../mercure/useEspaceMercure';
import { areaProposalKeys } from '../queryKeys';
import { LIVE_LIST_MATCHERS, listRules } from './liveList';

export type UseGetInfiniteAreaProposalsOptions =
  ApiInfiniteQueryOptions<ApiAreaProposalsGetCollectionResponse> & {
    /**
     * Keeps the loaded pages in step with the changes anyone makes, pushed over Mercure: no
     * refetch, but before the next page once a proposal joined or left the list.
     */
    live?: boolean;
  };

/**
 * The area proposals the user may see, `GET /api/area_proposals`, page after page. It starts
 * over from the first page whenever the filters change.
 */
export function useGetInfiniteAreaProposals(
  filters: MaybeRefOrGetter<InfiniteFilters<ApiAreaProposalsGetCollectionData['query']>> = {},
  options: UseGetInfiniteAreaProposalsOptions = {},
) {
  const { api } = useEspaceApi();
  const {
    live = false,
    queryKey = computed(() => areaProposalKeys.infiniteList(toValue(filters))),
    ...queryOptions
  } = options;

  const query = useInfiniteQuery<
    ApiAreaProposalsGetCollectionResponse,
    Error,
    InfiniteData<ApiAreaProposalsGetCollectionResponse, number>,
    QueryKey,
    number
  >({
    ...queryOptions,
    queryKey,
    initialPageParam: 1,
    // API Platform only gives `next` while there is a next page.
    getNextPageParam: (lastPage, _pages, page) => (lastPage.view?.next ? page + 1 : undefined),
    async queryFn({ pageParam, signal }) {
      const { data } = await api.apiAreaProposalsGetCollection({
        query: { ...toValue(filters), page: pageParam },
        // A refetch asks for the pages one after the other: stop it when the filters change,
        // or its last pages would be fetched with the new ones.
        signal,
        throwOnError: true,
      });
      return data;
    },
  });

  if (!live) {
    return query;
  }

  const { onUpdate, fetchNextPage } = useLiveInfiniteList(query, {
    queryKey: () => toValue(queryKey) as QueryKey,
    listsKey: areaProposalKeys.lists(),
    rules: () => listRules(toValue(filters)),
  });
  useEspaceMercure(LIVE_LIST_MATCHERS, onUpdate);

  return { ...query, fetchNextPage };
}
