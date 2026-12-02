// @vitest-environment jsdom
import { flushPromises, mount, type VueWrapper } from '@vue/test-utils';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';

import { configDefault } from '@lychen/vue-i18n/configs/ConfigDefault';
import { createI18n } from '@lychen/vue-i18n/configs/createI18n';

import LogActions from './LogActions.vue';

// The endpoints are the library's and have their own tests: here they only record what the page
// asks of them.
const endpoints = vi.hoisted(() => {
  function mutation() {
    return {
      mutate: vi.fn(),
      reset: vi.fn(),
      isPending: { value: false },
      isError: { value: false },
    };
  }
  return {
    journalEntry: mutation(),
    harvest: mutation(),
    inoculation: mutation(),
    retire: mutation(),
    startFruiting: mutation(),
  };
});
vi.mock('@lychen/vue-myko-api/endpoint/journal-entry/create-journal-entry', () => ({
  useCreateJournalEntry: () => endpoints.journalEntry,
}));
vi.mock('@lychen/vue-myko-api/endpoint/harvest/create-harvest', () => ({
  useCreateHarvest: () => endpoints.harvest,
}));
vi.mock('@lychen/vue-myko-api/endpoint/inoculation/create-inoculation', () => ({
  useCreateInoculation: () => endpoints.inoculation,
}));
vi.mock('@lychen/vue-myko-api/endpoint/mushroom-log/retire-mushroom-log', () => ({
  useRetireMushroomLog: () => endpoints.retire,
}));
vi.mock('@lychen/vue-myko-api/endpoint/mushroom-log/start-fruiting-mushroom-log', () => ({
  useStartFruitingMushroomLog: () => endpoints.startFruiting,
}));
vi.mock('@lychen/vue-myko-api/endpoint/strain/get-strains', () => ({
  useGetStrains: () => ({ data: { value: { member: [{ id: 'strain-1', name: 'M3782' }] } } }),
}));
const toast = vi.hoisted(() => vi.fn());
vi.mock('@lychen/vue-components-core/toast/use-toast', () => ({ toast }));

let wrapper: VueWrapper | undefined;

beforeEach(() => vi.clearAllMocks());
afterEach(() => wrapper?.unmount());

function renderActions(state: 'prepared' | 'incubating' | 'fruiting' | 'retired') {
  wrapper = mount(LogActions, {
    // The sheet rises in a portal, in the page: the wrapper must be in it too.
    attachTo: document.body,
    props: { log: { id: 'log-1', label: 'B-012', state } },
    global: { plugins: [createI18n({ ...configDefault(), locale: 'fr-FR' })] },
  });
}

function buttons() {
  return [...document.body.querySelectorAll('button')];
}

function buttonLabels() {
  return buttons().map((button) => button.textContent?.trim());
}

async function press(label: string) {
  buttons()
    .find((button) => button.textContent?.trim() === label)
    ?.click();
  await flushPromises();
}

describe('LogActions', () => {
  it.each([
    ['prepared', ['Inoculer', 'Journal', 'Retirer']],
    ['incubating', ['Peser une récolte', 'Journal', 'Elle fructifie', 'Retirer']],
    ['fruiting', ['Peser une récolte', 'Journal', 'Retirer']],
    ['retired', ['Journal']],
  ] as const)('offers a %s log what its lifecycle allows', (state, labels) => {
    renderActions(state);

    expect(buttonLabels()).toEqual(labels);
  });

  it('starts fruiting in one tap, without a sheet', async () => {
    renderActions('incubating');

    await press('Elle fructifie');

    expect(endpoints.startFruiting.mutate).toHaveBeenCalledWith('log-1', expect.any(Object));
    expect(document.body.querySelector('[role=dialog]')).toBeNull();

    endpoints.startFruiting.mutate.mock.calls[0]?.[1].onSuccess();
    expect(toast).toHaveBeenCalledWith({
      title: 'La bûche est en production.',
      variant: 'positive',
    });
  });

  it('weighs a harvest from a sheet, which closes with a toast once it is saved', async () => {
    renderActions('incubating');

    await press('Peser une récolte');
    const dialog = document.body.querySelector('[role=dialog]')!;
    expect(dialog.textContent).toContain('Saisie rapide pour la bûche B-012.');

    const weight = dialog.querySelector<HTMLInputElement>('input')!;
    weight.value = '350';
    weight.dispatchEvent(new Event('input', { bubbles: true }));
    weight.dispatchEvent(new Event('blur', { bubbles: true }));
    await flushPromises();
    dialog.querySelector('form')!.dispatchEvent(new Event('submit', { cancelable: true }));
    await flushPromises();

    const [variables, options] = endpoints.harvest.mutate.mock.calls[0] ?? [];
    expect(variables).toMatchObject({ mushroomLogId: 'log-1', input: { weightGrams: 350 } });

    options?.onSuccess();
    await flushPromises();
    expect(toast).toHaveBeenCalledWith({ title: 'Récolte enregistrée.', variant: 'positive' });
    expect(document.body.querySelector('[role=dialog]')).toBeNull();
  });

  it('asks before it retires a log, and retires it once it is confirmed', async () => {
    renderActions('fruiting');

    await press('Retirer');
    expect(endpoints.retire.mutate).not.toHaveBeenCalled();
    expect(document.body.querySelector('[role=dialog]')?.textContent).toContain('B-012');

    await press('Retirer la bûche');

    expect(endpoints.retire.mutate).toHaveBeenCalledWith('log-1', expect.any(Object));
  });
});
