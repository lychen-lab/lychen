import { describe, expect, it } from 'vitest';
import { applyChange, type ListPage, type ListRules } from './listChanges';

interface Item {
  uuid: string;
  rank: number;
  isOpen?: boolean;
}

function item(rank: number, isOpen?: boolean): Item {
  return { uuid: `item-${rank}`, rank, isOpen };
}

function page(ranked: number[], view?: ListPage<Item>['view']): ListPage<Item> {
  return { member: ranked.map((rank) => item(rank)), totalItems: 10, view };
}

function change(changed: Item) {
  return { uuid: changed.uuid, item: changed };
}

function ranks(pages: ListPage<Item>[]) {
  return pages.map(({ member }) => member.map(({ rank }) => rank));
}

// From the highest rank to the lowest.
const rules: ListRules<Item> = {
  matches: ({ isOpen }) => isOpen,
  compare: (a, b) => b.rank - a.rank,
};

describe('applyChange', () => {
  it('replaces an item where it is', () => {
    const changed = { ...item(5), isOpen: true };
    const { pages, isShifted } = applyChange([page([9, 7]), page([5, 3])], change(changed), rules);

    expect(pages[1]?.member[0]).toBe(changed);
    expect(pages[1]?.totalItems).toBe(10);
    expect(isShifted).toBe(false);
  });

  it('replaces an item without knowing whether it still matches', () => {
    const { pages } = applyChange([page([9, 7])], change(item(7)), rules);
    expect(ranks(pages)).toEqual([[9, 7]]);
    expect(applyChange([page([9, 7])], change(item(7)), {}).pages[0]?.member).toHaveLength(2);
  });

  it('removes an item deleted, or that no longer matches', () => {
    for (const removed of [{ uuid: 'item-7' }, change(item(7, false))]) {
      const { pages, isShifted } = applyChange([page([9, 7]), page([5])], removed, rules);
      expect(ranks(pages)).toEqual([[9], [5]]);
      expect(pages.map(({ totalItems }) => totalItems)).toEqual([9, 9]);
      expect(isShifted).toBe(true);
    }
  });

  it('adds an item at its place', () => {
    const before = [page([9, 7]), page([5, 3])];
    function add(rank: number) {
      return applyChange(before, change(item(rank, true)), rules);
    }

    expect(ranks(add(10).pages)).toEqual([
      [10, 9, 7],
      [5, 3],
    ]);
    expect(ranks(add(8).pages)).toEqual([
      [9, 8, 7],
      [5, 3],
    ]);
    expect(ranks(add(6).pages)).toEqual([
      [9, 7],
      [6, 5, 3],
    ]);
    expect(ranks(add(1).pages)).toEqual([
      [9, 7],
      [5, 3, 1],
    ]);
    expect(add(8).pages[0]?.totalItems).toBe(11);
    expect(add(8).isShifted).toBe(true);
  });

  it('adds the first item of an empty list', () => {
    expect(ranks(applyChange([page([])], change(item(1, true)), rules).pages)).toEqual([[1]]);
  });

  it('leaves an item of the pages before or after to them', () => {
    const before = [page([7, 5], { previous: '?page=1', next: '?page=3' })];
    expect(applyChange(before, change(item(9, true)), rules).pages).toBe(before);
    expect(applyChange(before, change(item(1, true)), rules).pages).toBe(before);
  });

  it('never adds an item without being sure of it, or of its place', () => {
    const before = [page([7, 5])];
    expect(applyChange(before, change(item(6)), rules).pages).toBe(before);
    expect(applyChange(before, change(item(6, false)), rules).pages).toBe(before);
    expect(applyChange(before, change(item(6, true)), {}).pages).toBe(before);
    expect(applyChange(before, change(item(6, true)), { ...rules, compare: undefined }).pages).toBe(
      before,
    );
    expect(applyChange(before, { uuid: 'item-6' }, rules).pages).toBe(before);
  });

  it('leaves out a total the API does not give', () => {
    const { pages } = applyChange([{ member: [item(1)] }], { uuid: 'item-1' }, rules);
    expect(pages).toEqual([{ member: [] }]);
  });
});
