import { computed, shallowRef, toValue, type MaybeRefOrGetter } from 'vue';

/**
 * The multiple selection of a list (the logs to give a bulk entry or to print labels for), over
 * the uuids the list shows now: `useItemSelection(() => logs.value.map((log) => log.uuid))`.
 *
 * What it says (`selectedUuids`, `allSelected`, `someSelected`) only ever concerns the items the list
 * shows, in the order of the list, so that a bulk entry never reaches a log that a filter hides.
 * What it remembers does not: an item that leaves the list for a moment is still selected when it
 * comes back, until `clear()`, which the screen calls once the entry is done.
 */
export function useItemSelection(visibleUuids: MaybeRefOrGetter<readonly string[]>) {
  const selected = shallowRef<ReadonlySet<string>>(new Set());

  const selectedUuids = computed(() =>
    toValue(visibleUuids).filter((uuid) => selected.value.has(uuid)),
  );
  const allSelected = computed(
    () =>
      selectedUuids.value.length > 0 && selectedUuids.value.length === toValue(visibleUuids).length,
  );
  /** At least one and not all: the "select all" checkbox is indeterminate. */
  const someSelected = computed(() => selectedUuids.value.length > 0 && !allSelected.value);

  function isSelected(uuid: string): boolean {
    return selected.value.has(uuid);
  }

  function toggle(uuid: string): void {
    const next = new Set(selected.value);
    if (!next.delete(uuid)) {
      next.add(uuid);
    }
    selected.value = next;
  }

  /** Selects the whole list, or unselects it when it is all selected. */
  function toggleAll(): void {
    const next = new Set(selected.value);
    const unselect = allSelected.value;
    for (const uuid of toValue(visibleUuids)) {
      if (unselect) {
        next.delete(uuid);
      } else {
        next.add(uuid);
      }
    }
    selected.value = next;
  }

  function clear(): void {
    selected.value = new Set();
  }

  return { selectedUuids, allSelected, someSelected, isSelected, toggle, toggleAll, clear };
}
