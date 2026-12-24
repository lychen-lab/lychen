import {
  useQueryClient,
  type InfiniteData,
  type QueryKey,
  type UseInfiniteQueryReturnType,
} from '@tanstack/vue-query';
import { ref, toValue, watch, type MaybeRefOrGetter, type Ref } from 'vue';
import {
  applyChange,
  type Identified,
  type ItemChange,
  type ListPage,
  type ListRules,
} from './listChanges';
import { isDeletion, updatedUuid, type MercureUpdate } from './useMercure';

export interface LiveListOptions<Item extends Identified> {
  /** The key of the list shown, as given to its query. */
  queryKey: MaybeRefOrGetter<QueryKey>;
  /** The key of every list of the resource (`lists()`): the others go stale. */
  listsKey: QueryKey;
  /** What the list holds, in which order: a getter when it follows the filters. */
  rules: MaybeRefOrGetter<ListRules<Item>>;
}

type InfiniteList<Item extends Identified> = UseInfiniteQueryReturnType<
  InfiniteData<ListPage<Item>, number>,
  Error
>;

/**
 * Keeps a list of `useQuery` in step with the updates pushed over Mercure, without asking the
 * API: however many fronts show the list, a change costs it no request. Gives the function to
 * pass the updates to, `useMercure`'s `onUpdate`.
 *
 * The change of an item that is not in the page shown only marks the lists as stale: they are
 * fetched again when Tanstack Query next has a reason to (a screen opened, the window focused).
 */
export function useLiveList<Item extends Identified>(
  query: { isFetching: Ref<boolean> },
  options: LiveListOptions<Item>,
): (update: MercureUpdate) => void {
  return useListUpdates<Item>(query.isFetching, options).onUpdate;
}

/**
 * As `useLiveList`, for a list of `useInfiniteQuery`. Its `fetchNextPage` replaces the query's:
 * once items joined or left the list, it first fetches the loaded pages again, or the next one
 * would repeat an item or skip one. Only the user who asks for more pays for it.
 */
export function useLiveInfiniteList<Item extends Identified>(
  query: Pick<InfiniteList<Item>, 'isFetching' | 'refetch' | 'fetchNextPage'>,
  options: LiveListOptions<Item>,
) {
  const { onUpdate, isShifted } = useListUpdates<Item>(query.isFetching, options);
  let realigned: ReturnType<typeof query.fetchNextPage> | undefined;

  async function realignAndFetchNextPage(...args: Parameters<typeof query.fetchNextPage>) {
    isShifted.value = false;
    const { isError } = await query.refetch();
    if (isError) {
      isShifted.value = true;
    }
    return query.fetchNextPage(...args);
  }

  function fetchNextPage(
    ...args: Parameters<typeof query.fetchNextPage>
  ): ReturnType<typeof query.fetchNextPage> {
    if (!realigned && !isShifted.value) {
      return query.fetchNextPage(...args);
    }
    // One at a time: a second call would cancel the first one's requests.
    realigned ??= realignAndFetchNextPage(...args).finally(() => {
      realigned = undefined;
    });
    return realigned;
  }

  return { onUpdate, fetchNextPage };
}

function useListUpdates<Item extends Identified>(
  isFetching: Ref<boolean>,
  { queryKey, listsKey, rules }: LiveListOptions<Item>,
) {
  const queryClient = useQueryClient();
  const isShifted = ref(false);
  /** Received while the list was being fetched. */
  let missed: MercureUpdate[] = [];

  function apply(update: MercureUpdate) {
    const change: ItemChange<Item> = {
      uuid: updatedUuid(update),
      // An update carries the item as the API returns it.
      item: isDeletion(update) ? undefined : (update as unknown as Item),
    };
    const key = toValue(queryKey);
    const data = queryClient.getQueryData<ListPage<Item> | InfiniteData<ListPage<Item>>>(key);
    if (data) {
      const before = 'pages' in data ? data.pages : [data];
      const after = applyChange(before, change, toValue(rules));
      if (after.pages !== before) {
        isShifted.value ||= after.isShifted;
        queryClient.setQueryData(
          key,
          'pages' in data ? { ...data, pages: after.pages } : keepSize(data, after.pages[0]!),
        );
      }
    }
    // The other lists may hold the item too, and this one is no longer what the API would give.
    void queryClient.invalidateQueries({ queryKey: listsKey, refetchType: 'none' });
  }

  function onUpdate(update: MercureUpdate) {
    if (isFetching.value) {
      missed.push(update);
    }
    apply(update);
  }

  // An answer on its way may date from before the updates received meanwhile, and replaces the
  // list: apply them again.
  watch(isFetching, (isStillFetching) => {
    if (!isStillFetching) {
      const updates = missed;
      missed = [];
      updates.forEach(apply);
    }
  });

  watch(
    () => toValue(queryKey),
    () => {
      isShifted.value = false;
    },
  );

  return { onUpdate, isShifted };
}

/** An item added to a page that is not the last one pushes its last item to the next. */
function keepSize<Item extends Identified>(
  before: ListPage<Item>,
  after: ListPage<Item>,
): ListPage<Item> {
  return before.view?.next && after.member.length > before.member.length
    ? { ...after, member: after.member.slice(0, before.member.length) }
    : after;
}
