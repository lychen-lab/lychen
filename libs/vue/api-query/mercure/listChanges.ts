/** What identifies an item: the uuid that every API gives its resources. */
export interface Identified {
  uuid: string;
}

/** A page of a list, as API Platform gives it. */
export interface ListPage<Item extends Identified> {
  member: Item[];
  totalItems?: number;
  view?: { next?: string | null; previous?: string | null };
}

/** What a list needs to know of its items to follow their changes without asking the API. */
export interface ListRules<Item extends Identified> {
  /**
   * Whether the list, given its filters, holds this item: an item that no longer matches leaves
   * it, one that does joins it. Undefined when the front cannot tell (a filter on something the
   * item does not carry, an item the user may not be allowed to see): it is then updated where
   * it is shown, but never added.
   */
  matches?: (item: Item) => boolean | undefined;
  /**
   * The list's order, as `Array.sort` takes it. Without it, no item is ever added, as nothing
   * says where.
   */
  compare?: (a: Item, b: Item) => number;
}

/** An item as it now is, or its uuid alone once deleted. */
export interface ItemChange<Item extends Identified> {
  uuid: string;
  item?: Item;
}

export interface ChangedPages<Page> {
  pages: Page[];
  /**
   * Whether an item joined or left: the API's own pages moved by one, so the page after these
   * would repeat an item, or skip one.
   */
  isShifted: boolean;
}

/**
 * Brings the change of an item to consecutive pages of a list: the item is replaced where it
 * is, removed, or added at its place. A change that concerns none of these pages gives them
 * back as they are.
 */
export function applyChange<Item extends Identified, Page extends ListPage<Item>>(
  pages: Page[],
  { uuid, item }: ItemChange<Item>,
  { matches, compare }: ListRules<Item>,
): ChangedPages<Page> {
  const belongs = item === undefined ? false : matches?.(item);

  if (pages.some((page) => page.member.some((other) => other.uuid === uuid))) {
    if (item === undefined || belongs === false) {
      return {
        pages: pages.map((page) =>
          withMembers(
            page,
            page.member.filter((other) => other.uuid !== uuid),
            -1,
          ),
        ),
        isShifted: true,
      };
    }
    return {
      pages: pages.map((page) =>
        withMembers(
          page,
          page.member.map((other) => (other.uuid === uuid ? item : other)),
        ),
      ),
      isShifted: false,
    };
  }

  const position =
    item !== undefined && belongs && compare ? findPosition(pages, item, compare) : undefined;
  if (item === undefined || !position) {
    return { pages, isShifted: false };
  }
  return {
    pages: pages.map((page, index) =>
      withMembers(
        page,
        index === position.page ? page.member.toSpliced(position.index, 0, item) : page.member,
        1,
      ),
    ),
    isShifted: true,
  };
}

/** Where the item goes in these pages, or undefined when it is in one before or after them. */
function findPosition<Item extends Identified>(
  pages: ListPage<Item>[],
  item: Item,
  compare: (a: Item, b: Item) => number,
): { page: number; index: number } | undefined {
  const page = pages.findIndex(({ member }) => member.some((other) => compare(item, other) < 0));
  if (page === -1) {
    const last = pages.at(-1);
    return last && !last.view?.next
      ? { page: pages.length - 1, index: last.member.length }
      : undefined;
  }
  const index = pages[page]!.member.findIndex((other) => compare(item, other) < 0);
  const isBeforeAll =
    pages.slice(0, page).every(({ member }) => member.length === 0) && index === 0;
  return isBeforeAll && pages[0]?.view?.previous ? undefined : { page, index };
}

function withMembers<Item extends Identified, Page extends ListPage<Item>>(
  page: Page,
  member: Item[],
  added = 0,
): Page {
  return {
    ...page,
    member,
    ...(page.totalItems === undefined ? {} : { totalItems: Math.max(0, page.totalItems + added) }),
  };
}
