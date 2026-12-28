import type { ApiAreaMatchMessagesGetCollectionResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiInfiniteQueryOptions } from '@lychen/vue-api-query/options';
import { useInfiniteQuery, type InfiniteData, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaMatchKeys } from '../../area-match/queryKeys';

export type UseGetInfiniteAreaMatchMessagesOptions =
  ApiInfiniteQueryOptions<ApiAreaMatchMessagesGetCollectionResponse>;

/** The order of the pages: the newest messages first, then older and older ones. */
const NEWEST_FIRST = { 'order[createdAt]': 'desc' } as const;

/**
 * A contact's conversation, `GET /api/area_match_messages?match=<uuid>`, the newest messages
 * first, page after page: each next page holds older ones. A screen shows them the other way
 * round. Only the contact's two parties read it (an empty list for anyone else).
 */
export function useGetInfiniteAreaMatchMessages(
  matchUuid: MaybeRefOrGetter<string | null | undefined>,
  options: UseGetInfiniteAreaMatchMessagesOptions = {},
) {
  const { api } = useEspaceApi();
  const { enabled = true, ...queryOptions } = options;

  return useInfiniteQuery<
    ApiAreaMatchMessagesGetCollectionResponse,
    Error,
    InfiniteData<ApiAreaMatchMessagesGetCollectionResponse, number>,
    QueryKey,
    number
  >({
    queryKey: computed(() => areaMatchKeys.messages(toValue(matchUuid) ?? '', NEWEST_FIRST)),
    ...queryOptions,
    enabled: computed(() => Boolean(toValue(matchUuid)) && toValue(enabled)),
    initialPageParam: 1,
    // API Platform only gives `next` while there is a next page.
    getNextPageParam: (lastPage, _pages, page) => (lastPage.view?.next ? page + 1 : undefined),
    async queryFn({ pageParam, signal }) {
      const current = toValue(matchUuid);
      if (!current) {
        throw new Error('useGetInfiniteAreaMatchMessages: there is no contact to read yet.');
      }
      const { data } = await api.apiAreaMatchMessagesGetCollection({
        query: { match: current, ...NEWEST_FIRST, page: pageParam },
        signal,
        throwOnError: true,
      });
      return data;
    },
  });
}
