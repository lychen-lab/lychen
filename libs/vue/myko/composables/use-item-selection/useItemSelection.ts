import { computed, shallowRef, toValue, type MaybeRefOrGetter } from 'vue';

/**
 * The multiple selection of a list (the logs to give a bulk entry or to print labels for), over
 * the ids the list shows now: `useItemSelection(() => logs.value.map((log) => log.id))`.
 *
 * What it says (`selectedIds`, `allSelected`, `someSelected`) only ever concerns the items the list
 * shows, in the order of the list, so that a bulk entry never reaches a log that a filter hides.
 * What it remembers does not: an item that leaves the list for a moment is still selected when it
 * comes back, until `clear()`, which the screen calls once the entry is done.
 */
export function useItemSelection(visibleIds: MaybeRefOrGetter<readonly string[]>) {
  const selected = shallowRef<ReadonlySet<string>>(new Set());

  const selectedIds = computed(() => toValue(visibleIds).filter((id) => selected.value.has(id)));
  const allSelected = computed(
    () => selectedIds.value.length > 0 && selectedIds.value.length === toValue(visibleIds).length,
  );
  /** At least one and not all: the "select all" checkbox is indeterminate. */
  const someSelected = computed(() => selectedIds.value.length > 0 && !allSelected.value);

  function isSelected(id: string): boolean {
    return selected.value.has(id);
  }

  function toggle(id: string): void {
    const next = new Set(selected.value);
    if (!next.delete(id)) {
      next.add(id);
    }
    selected.value = next;
  }

  /** Selects the whole list, or unselects it when it is all selected. */
  function toggleAll(): void {
    const next = new Set(selected.value);
    const unselect = allSelected.value;
    for (const id of toValue(visibleIds)) {
      if (unselect) {
        next.delete(id);
      } else {
        next.add(id);
      }
    }
    selected.value = next;
  }

  function clear(): void {
    selected.value = new Set();
  }

  return { selectedIds, allSelected, someSelected, isSelected, toggle, toggleAll, clear };
}
