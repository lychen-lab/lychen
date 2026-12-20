import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import type { ApiInfiniteQueryOptions } from '@lychen/vue-api-query/options';
import {
  useInfiniteQuery,
  useQueryClient,
  type InfiniteData,
  type QueryKey,
} from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { useEspaceMercure } from '../../../mercure/useEspaceMercure';
import { areaMatchKeys } from '../../area-match/queryKeys';
import { mapToModel, type Member } from './mapToModel';

export type UseGetInfiniteAreaMatchMessagesOptions = ApiInfiniteQueryOptions<Collection<Member>> & {
  /** Refetches the loaded pages whenever either party writes, pushed over Mercure. */
  live?: boolean;
};

/** The order of the pages: the newest messages first, then older and older ones. */
const NEWEST_FIRST = { 'order[createdAt]': 'desc' } as const;

/**
 * A contact's conversation, `GET /api/area_match_messages?match=<uuid>`, the newest messages
 * first, page after page: each next page holds older ones. A screen shows them the other way
 * round. Only the contact's two parties read it (an empty list for anyone else).
 */
export function useGetInfiniteAreaMatchMessages(
  matchId: MaybeRefOrGetter<string | undefined>,
  options: UseGetInfiniteAreaMatchMessagesOptions = {},
) {
  const { api } = useEspaceApi();
  const { enabled = true, live = false, ...queryOptions } = options;

  const query = useInfiniteQuery<
    Collection<Member>,
    Error,
    InfiniteData<Collection<Member>, number>,
    QueryKey,
    number
  >({
    queryKey: computed(() => areaMatchKeys.messages(toValue(matchId) ?? '', NEWEST_FIRST)),
    ...queryOptions,
    enabled: computed(() => Boolean(toValue(matchId)) && toValue(enabled)),
    initialPageParam: 1,
    // API Platform only gives `next` while there is a next page.
    getNextPageParam: (lastPage, _pages, page) => (lastPage.view?.next ? page + 1 : undefined),
    async queryFn({ pageParam, signal }) {
      const current = toValue(matchId);
      if (!current) {
        throw new Error('useGetInfiniteAreaMatchMessages: there is no contact to read yet.');
      }
      const { data } = await api.apiAreaMatchMessagesGetCollection({
        query: { match: current, ...NEWEST_FIRST, page: pageParam },
        signal,
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });

  if (live) {
    const queryClient = useQueryClient();
    useEspaceMercure(
      () => {
        const current = toValue(matchId);
        return current ? [{ match: `/api/area_matches/${current}/messages` }] : [];
      },
      // An update leaves out who wrote it for the reader (`mine`): read the pages again, which
      // also keeps their bounds right as the new message shifts every page by one.
      () =>
        queryClient.invalidateQueries({
          queryKey: areaMatchKeys.messages(toValue(matchId) ?? '', NEWEST_FIRST),
        }),
    );
  }

  return query;
}
