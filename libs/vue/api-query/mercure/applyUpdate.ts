import type { InfiniteData, QueryClient, QueryKey } from '@tanstack/vue-query';
import type { MercureUpdate } from './useMercure';

/** A resource whose reads, Get and GetCollection, follow the updates its API publishes. */
export interface LiveResource {
  /** Its cache keys, from `createResourceQueryKeys`. */
  keys: { lists: () => QueryKey; detail: (uuid: string) => QueryKey };
  /**
   * Whether its lists give their items other fields than its Get: an update, which carries what
   * the Get returns, then never replaces an item in them. They are only refetched.
   */
  hasOtherListFields?: boolean;
  /**
   * The fields that depend on who reads the item (whether it is theirs…): no update carries them,
   * as it is the same for everyone. The cache keeps its own.
   */
  readerFields?: string[];
  /**
   * For an update that cannot be applied, as it leaves out what only the API can tell this reader
   * (their unread messages…), or is read with another item (a message, with its conversation): the
   * uuid of the item to refetch, where a screen shows it, with the lists.
   */
  refetchedUuid?: (update: MercureUpdate) => string;
}

interface ListPage {
  member: Record<string, unknown>[];
}

/** What takes the place of an item of the cache. */
type Replace = (item: object) => Record<string, unknown>;

/**
 * Brings an update to the cache without asking the API: the item is replaced wherever it is
 * already, in its Get and in the lists, whatever their filters. Which items a list holds, in
 * which order, only the API can tell: the lists are marked as stale, for `useLiveResources` to
 * refetch.
 *
 * An update that is an `@id` alone says that the item is gone, or that the API has to be asked who
 * may still read it: its Get, if a screen shows it, is fetched again.
 */
export function applyUpdate(
  queryClient: QueryClient,
  { keys, hasOtherListFields = false, readerFields = [], refetchedUuid }: LiveResource,
  update: MercureUpdate,
): void {
  const uuid = refetchedUuid?.(update) ?? updatedUuid(update);
  const detailKey = keys.detail(uuid);
  const isWhole = !refetchedUuid && Object.keys(update).length > 1;
  function replace(item: object) {
    return { ...update, ...pick(item, readerFields) };
  }

  if (isWhole) {
    queryClient.setQueriesData({ queryKey: detailKey, exact: true }, (item?: object) =>
      item === undefined ? undefined : replace(item),
    );
    if (!hasOtherListFields) {
      queryClient.setQueriesData({ queryKey: keys.lists() }, (list: unknown) =>
        replaceInList(list, uuid, replace),
      );
    }
  }
  void queryClient.invalidateQueries({
    queryKey: detailKey,
    // What is read of the item (its workflow…) is not in the update. Nor is an answer on its way,
    // which may date from before it and would replace it.
    predicate: ({ queryKey, state }) =>
      !isWhole || queryKey.length > detailKey.length || state.fetchStatus === 'fetching',
  });
  // After the replacement, which marks what it changes as fresh.
  void queryClient.invalidateQueries({ queryKey: keys.lists(), refetchType: 'none' });
}

/** The path of the collection an update's resource belongs to: `/api/area_proposals`. */
export function updatedCollection(update: MercureUpdate): string {
  return update['@id'].slice(0, update['@id'].lastIndexOf('/'));
}

function updatedUuid(update: MercureUpdate): string {
  return update['@id'].slice(update['@id'].lastIndexOf('/') + 1);
}

function pick(item: object, fields: string[]): Record<string, unknown> {
  return Object.fromEntries(Object.entries(item).filter(([field]) => fields.includes(field)));
}

/**
 * The page, or the pages loaded one after the other, with the item replaced. Undefined, which
 * leaves the cache as it is, when it is not there, or when the data is no list (counts).
 */
function replaceInList(list: unknown, uuid: string, replace: Replace): unknown {
  if (isListPage(list)) {
    return replaceInPage(list, uuid, replace);
  }
  if (isInfinite(list) && list.pages.some((page) => holds(page, uuid))) {
    return { ...list, pages: list.pages.map((page) => replaceInPage(page, uuid, replace) ?? page) };
  }
  return undefined;
}

function replaceInPage(page: ListPage, uuid: string, replace: Replace): ListPage | undefined {
  return holds(page, uuid)
    ? { ...page, member: page.member.map((item) => (item.uuid === uuid ? replace(item) : item)) }
    : undefined;
}

function holds({ member }: ListPage, uuid: string): boolean {
  return member.some((item) => item.uuid === uuid);
}

function isListPage(data: unknown): data is ListPage {
  return Array.isArray((data as Partial<ListPage> | undefined)?.member);
}

function isInfinite(data: unknown): data is InfiniteData<ListPage> {
  const pages = (data as Partial<InfiniteData<unknown>> | undefined)?.pages;
  return Array.isArray(pages) && pages.every(isListPage);
}
