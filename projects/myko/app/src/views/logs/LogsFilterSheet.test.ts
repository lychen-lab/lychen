// @vitest-environment jsdom
import { afterEach, describe, expect, it, vi } from 'vitest';

import { buttonByText, click, flushPromises, mountComponent } from '@lychen/vue-myko/testing/dom';

import type { LogFilters } from './filters';
import LogsFilterSheet from './LogsFilterSheet.vue';

// jsdom has no layout: Reka's select measures and scrolls its list.
globalThis.ResizeObserver ??= class {
  observe() {}
  unobserve() {}
  disconnect() {}
};
Element.prototype.scrollIntoView = () => {};

let mounted: ReturnType<typeof mountComponent> | undefined;

afterEach(() => mounted?.unmount());

function renderSheet(filters: LogFilters = {}, listeners: Record<string, () => void> = {}) {
  mounted = mountComponent(LogsFilterSheet, {
    filters,
    zones: [{ value: 'zone-1', label: 'Sous-bois' }],
    woodSpecies: [{ value: 'wood-1', label: 'Chêne' }],
    fungusSpecies: [{ value: 'fungus-1', label: 'Shiitake' }],
    ...listeners,
  });
}

function trigger() {
  return document.body.querySelector('button') ?? undefined;
}

describe('LogsFilterSheet', () => {
  it('counts the filters that are set on its button', () => {
    renderSheet({ zone: 'zone-1', state: 'fruiting' });

    expect(trigger()?.textContent?.trim()).toBe('Filtres (2)');
  });

  it('does not count the search by label, which has its own field', () => {
    renderSheet({ label: 'B-01' });

    expect(trigger()?.textContent?.trim()).toBe('Filtres');
  });

  it('opens with the four filters of the sheet', async () => {
    renderSheet();
    expect(document.body.textContent).not.toContain('Filtrer les bûches');

    await click(trigger());

    const text = document.body.textContent;
    expect(text).toContain('Filtrer les bûches');
    for (const label of ['Zone', 'État', 'Essence', 'Espèce']) {
      expect(text).toContain(label);
    }
  });

  it('asks the screen to reset the filters', async () => {
    const onReset = vi.fn();
    renderSheet({ zone: 'zone-1' }, { onReset });

    await click(trigger());
    await click(buttonByText(document.body, 'Réinitialiser'));

    expect(onReset).toHaveBeenCalledTimes(1);
  });

  it('tells the screen which filter changed, and its value', async () => {
    const onChange = vi.fn();
    renderSheet({}, { onChange });
    await click(trigger());

    document.body
      .querySelector('#logs-filter-zone')
      ?.dispatchEvent(new KeyboardEvent('keydown', { key: 'Enter', bubbles: true }));
    await flushPromises();
    const option = [...document.body.querySelectorAll('[role=option]')].find(
      (element) => element.textContent?.trim() === 'Sous-bois',
    );
    await click(option);

    expect(onChange).toHaveBeenCalledWith('zone', 'zone-1');
  });
});
