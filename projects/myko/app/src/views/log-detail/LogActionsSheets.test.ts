// @vitest-environment jsdom
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';

import {
  buttonByText,
  click,
  fieldByLabel,
  flushPromises,
  mountComponent,
  setValue,
  submitForm,
} from '@lychen/vue-myko/testing/dom';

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

let mounted: ReturnType<typeof mountComponent> | undefined;

beforeEach(() => vi.clearAllMocks());
afterEach(() => mounted?.unmount());

function renderActions(state: 'prepared' | 'incubating' | 'fruiting' | 'retired') {
  mounted = mountComponent(LogActions, { log: { id: 'log-1', label: 'B-012', state } });
}

function buttonLabels() {
  return [...document.body.querySelectorAll('button')].map((button) => button.textContent?.trim());
}

function dialog() {
  return document.body.querySelector('[role=dialog]');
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

    await click(buttonByText(document.body, 'Elle fructifie'));

    expect(endpoints.startFruiting.mutate).toHaveBeenCalledWith('log-1', expect.any(Object));
    expect(dialog()).toBeNull();

    endpoints.startFruiting.mutate.mock.calls[0]?.[1].onSuccess();
    expect(toast).toHaveBeenCalledWith({
      title: 'La bûche est en production.',
      variant: 'positive',
    });
  });

  it('weighs a harvest from a sheet, which closes with a toast once it is saved', async () => {
    renderActions('incubating');

    await click(buttonByText(document.body, 'Peser une récolte'));
    expect(dialog()?.textContent).toContain('Saisie rapide pour la bûche B-012.');

    const weight = fieldByLabel(document.body, 'Poids (g)');
    await setValue(weight, '350');
    weight?.dispatchEvent(new FocusEvent('blur'));
    await submitForm(document.body);

    const [variables, options] = endpoints.harvest.mutate.mock.calls[0] ?? [];
    expect(variables).toMatchObject({ mushroomLogId: 'log-1', input: { weightGrams: 350 } });

    options?.onSuccess();
    await flushPromises();
    expect(toast).toHaveBeenCalledWith({ title: 'Récolte enregistrée.', variant: 'positive' });
    expect(dialog()).toBeNull();
  });

  it('asks before it retires a log, and retires it once it is confirmed', async () => {
    renderActions('fruiting');

    await click(buttonByText(document.body, 'Retirer'));
    expect(endpoints.retire.mutate).not.toHaveBeenCalled();
    expect(dialog()?.textContent).toContain('B-012');

    await click(buttonByText(document.body, 'Retirer la bûche'));

    expect(endpoints.retire.mutate).toHaveBeenCalledWith('log-1', expect.any(Object));
  });
});
