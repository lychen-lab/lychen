// @vitest-environment jsdom
import { flushPromises, mount, type VueWrapper } from '@vue/test-utils';
import { afterEach, describe, expect, it } from 'vitest';

import { configDefault } from '@lychen/vue-i18n/configs/ConfigDefault';
import { createI18n } from '@lychen/vue-i18n/configs/createI18n';

import LogsFilterSheet from './LogsFilterSheet.vue';
import type { LogFilters } from './filters';

let wrapper: VueWrapper | undefined;

afterEach(() => wrapper?.unmount());

function renderSheet(filters: LogFilters = {}) {
  wrapper = mount(LogsFilterSheet, {
    // The sheet rises in a portal, in the page: the wrapper must be in it too.
    attachTo: document.body,
    props: {
      filters,
      zones: [{ value: 'zone-1', label: 'Sous-bois' }],
      woodSpecies: [{ value: 'wood-1', label: 'Chêne' }],
      fungusSpecies: [{ value: 'fungus-1', label: 'Shiitake' }],
    },
    global: { plugins: [createI18n({ ...configDefault(), locale: 'fr-FR' })] },
  });
  return wrapper;
}

function trigger() {
  return document.body.querySelector('button')!;
}

// jsdom has no layout: Reka's select measures and scrolls its list.
globalThis.ResizeObserver ??= class {
  observe() {}
  unobserve() {}
  disconnect() {}
};
Element.prototype.scrollIntoView = () => {};

describe('LogsFilterSheet', () => {
  it('counts the filters that are set on its button', () => {
    renderSheet({ zone: 'zone-1', state: 'fruiting' });

    expect(trigger().textContent?.trim()).toBe('Filtres (2)');
  });

  it('does not count the search by label, which has its own field', () => {
    renderSheet({ label: 'B-01' });

    expect(trigger().textContent?.trim()).toBe('Filtres');
  });

  it('opens with the four filters of the sheet', async () => {
    renderSheet();
    expect(document.body.textContent).not.toContain('Filtrer les bûches');

    trigger().click();
    await wrapper!.vm.$nextTick();

    const text = document.body.textContent;
    expect(text).toContain('Filtrer les bûches');
    for (const label of ['Zone', 'État', 'Essence', 'Espèce']) {
      expect(text).toContain(label);
    }
  });

  it('asks the screen to reset the filters', async () => {
    renderSheet({ zone: 'zone-1' });

    trigger().click();
    await wrapper!.vm.$nextTick();
    [...document.body.querySelectorAll('button')]
      .find((button) => button.textContent?.trim() === 'Réinitialiser')!
      .click();

    expect(wrapper!.emitted('reset')).toHaveLength(1);
  });

  it('tells the screen which filter changed, and its value', async () => {
    renderSheet();
    trigger().click();
    await wrapper!.vm.$nextTick();

    document.body
      .querySelector('#logs-filter-zone')!
      .dispatchEvent(new KeyboardEvent('keydown', { key: 'Enter', bubbles: true }));
    await wrapper!.vm.$nextTick();
    [...document.body.querySelectorAll('[role=option]')]
      .find((option) => option.textContent?.trim() === 'Sous-bois')!
      .dispatchEvent(new MouseEvent('click', { bubbles: true }));
    await flushPromises();

    expect(wrapper!.emitted('change')).toEqual([['zone', 'zone-1']]);
  });
});
