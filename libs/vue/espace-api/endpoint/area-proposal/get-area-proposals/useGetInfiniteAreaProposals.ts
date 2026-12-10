import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import type { ApiAreaProposalsGetCollectionData } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiInfiniteQueryOptions } from '@lychen/vue-api-query/options';
import type { InfiniteFilters } from '@lychen/vue-api-query/queryKeys';
import {
  useInfiniteQuery,
  useQueryClient,
  type InfiniteData,
  type QueryKey,
} from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { useEspaceMercure } from '../../../mercure/useEspaceMercure';
import { areaProposalKeys } from '../queryKeys';
import { mapToModel, type Member } from './mapToModel';

export type UseGetInfiniteAreaProposalsOptions = ApiInfiniteQueryOptions<Collection<Member>> & {
  /** Refetches every loaded page whenever anyone creates, changes or deletes a proposal. */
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
  const { live = false, ...queryOptions } = options;

  const query = useInfiniteQuery<
    Collection<Member>,
    Error,
    InfiniteData<Collection<Member>, number>,
    QueryKey,
    number
  >({
    queryKey: computed(() => areaProposalKeys.infiniteList(toValue(filters))),
    ...queryOptions,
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
      return mapToModel(data);
    },
  });

  if (live) {
    const queryClient = useQueryClient();
    useEspaceMercure([{ match: '/api/area_proposals/:uuid', matchType: 'urlpattern' }], () =>
      queryClient.invalidateQueries({ queryKey: areaProposalKeys.lists() }),
    );
  }

  return query;
}
