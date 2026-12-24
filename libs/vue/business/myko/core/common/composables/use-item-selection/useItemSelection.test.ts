import { describe, expect, it } from 'vitest';
import { effectScope, ref } from 'vue';

import { useItemSelection } from './useItemSelection';

function inScope<T>(run: () => T): T {
  return effectScope().run(run) as T;
}

describe('useItemSelection', () => {
  it('selects and unselects one item at a time, and says them in the order of the list', () => {
    const selection = inScope(() => useItemSelection(['a', 'b', 'c']));
    expect(selection.selectedUuids.value).toEqual([]);

    selection.toggle('c');
    selection.toggle('a');

    expect(selection.selectedUuids.value).toEqual(['a', 'c']);
    expect(selection.isSelected('b')).toBe(false);
    expect(selection.someSelected.value).toBe(true);
    expect(selection.allSelected.value).toBe(false);

    selection.toggle('a');

    expect(selection.selectedUuids.value).toEqual(['c']);
  });

  it('completes a partial selection, then unselects the whole list', () => {
    const selection = inScope(() => useItemSelection(['a', 'b', 'c']));

    selection.toggle('b');
    selection.toggleAll();
    expect(selection.selectedUuids.value).toEqual(['a', 'b', 'c']);
    expect(selection.allSelected.value).toBe(true);
    expect(selection.someSelected.value).toBe(false);

    selection.toggleAll();
    expect(selection.selectedUuids.value).toEqual([]);
  });

  it('clears the selection', () => {
    const selection = inScope(() => useItemSelection(['a', 'b']));

    selection.toggleAll();
    selection.clear();

    expect(selection.selectedUuids.value).toEqual([]);
  });

  it('follows the list: what a filter hides is not reported, and is back when the filter is lifted', () => {
    const visible = ref(['a', 'b', 'c']);
    const selection = inScope(() => useItemSelection(visible));

    selection.toggleAll();
    visible.value = ['b'];
    expect(selection.selectedUuids.value).toEqual(['b']);
    expect(selection.allSelected.value).toBe(true);

    visible.value = ['a', 'b', 'c'];
    expect(selection.selectedUuids.value).toEqual(['a', 'b', 'c']);
  });

  it('selects only what the list shows now when "all" is chosen under a filter', () => {
    const visible = ref(['a', 'b', 'c']);
    const selection = inScope(() => useItemSelection(visible));

    visible.value = ['a', 'b'];
    selection.toggleAll();
    visible.value = ['a', 'b', 'c'];

    expect(selection.selectedUuids.value).toEqual(['a', 'b']);
    expect(selection.someSelected.value).toBe(true);
  });
});
