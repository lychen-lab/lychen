// @vitest-environment jsdom
// Tests `LogActions.vue`, under another name: `logActions.test.ts` is the other file's, and two
// names that differ only by case clash on some file systems.
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';

import {
  buttonByText,
  chooseOption,
  click,
  enterNumber,
  flushPromises,
  mountComponent,
  submitForm,
} from '@lychen/vue-business-myko-core/testing/dom';

import LogActions from './LogActions.vue';

// The endpoints are the library's and have their own tests: here they only record what the page
// asks of them.
const endpoints = await vi.hoisted(async () => {
  const { ref } = await import('vue');

  function mutation() {
    const isError = ref(false);
    return {
      mutate: vi.fn(),
      // As the real one: it forgets the failure.
      reset: vi.fn(() => {
        isError.value = false;
      }),
      isPending: { value: false },
      isError,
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
vi.mock('@lychen/vue-business-myko-api/endpoints/journal-entry/create-journal-entry', () => ({
  useCreateJournalEntry: () => endpoints.journalEntry,
}));
vi.mock('@lychen/vue-business-myko-api/endpoints/harvest/create-harvest', () => ({
  useCreateHarvest: () => endpoints.harvest,
}));
vi.mock('@lychen/vue-business-myko-api/endpoints/inoculation/create-inoculation', () => ({
  useCreateInoculation: () => endpoints.inoculation,
}));
vi.mock('@lychen/vue-business-myko-api/endpoints/mushroom-log/retire-mushroom-log', () => ({
  useRetireMushroomLog: () => endpoints.retire,
}));
vi.mock('@lychen/vue-business-myko-api/endpoints/mushroom-log/start-fruiting-mushroom-log', () => ({
  useStartFruitingMushroomLog: () => endpoints.startFruiting,
}));
vi.mock('@lychen/vue-business-myko-api/endpoints/strain/get-strains', () => ({
  useGetStrains: () => ({ data: { value: { member: [{ uuid: 'strain-1', name: 'M3782' }] } } }),
}));
const toast = vi.hoisted(() => vi.fn());
vi.mock('@lychen/vue-components-core/toast/use-toast', () => ({ toast }));

let mounted: ReturnType<typeof mountComponent> | undefined;

beforeEach(() => {
  vi.clearAllMocks();
  for (const endpoint of Object.values(endpoints)) {
    endpoint.isError.value = false;
  }
});
afterEach(() => mounted?.unmount());

function renderActions(state: 'prepared' | 'incubating' | 'fruiting' | 'retired') {
  mounted = mountComponent(LogActions, { log: { uuid: 'log-1', label: 'B-012', state } });
}

function buttonLabels() {
  return [...document.body.querySelectorAll('button')].map((button) => button.textContent?.trim());
}

function dialog() {
  return document.body.querySelector('[role=dialog]');
}

describe('LogActions', () => {
  it('offers an incubating log its actions, in order', () => {
    renderActions('incubating');

    expect(buttonLabels()).toEqual(['Peser une récolte', 'Journal', 'Elle fructifie', 'Retirer']);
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

    await enterNumber(document.body, 'Poids (g)', '350');
    await submitForm(document.body);

    const [variables, options] = endpoints.harvest.mutate.mock.calls[0] ?? [];
    expect(variables).toMatchObject({ mushroomLog: 'log-1', input: { weightGrams: 350 } });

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

  it('writes a journal entry from a sheet', async () => {
    renderActions('incubating');

    await click(buttonByText(document.body, 'Journal'));
    await click(buttonByText(dialog()!, 'Trempage'));
    await submitForm(document.body);

    expect(endpoints.journalEntry.mutate).toHaveBeenCalledWith(
      { mushroomLog: 'log-1', input: expect.objectContaining({ kind: 'soaking' }) },
      expect.any(Object),
    );
  });

  it('inoculates a prepared log from a sheet', async () => {
    renderActions('prepared');

    await click(buttonByText(document.body, 'Inoculer'));
    await chooseOption(document.body, 'Souche', 'M3782');
    await submitForm(document.body);

    expect(endpoints.inoculation.mutate).toHaveBeenCalledWith(
      { mushroomLog: 'log-1', input: expect.objectContaining({ strain: 'strain-1' }) },
      expect.any(Object),
    );
  });

  it('clears the last failure when a sheet opens again', async () => {
    endpoints.harvest.isError.value = true;
    renderActions('incubating');

    await click(buttonByText(document.body, 'Peser une récolte'));

    expect(endpoints.harvest.reset).toHaveBeenCalledTimes(1);
    expect(dialog()?.querySelector('[role=alert]')).toBeNull();
  });

  it('says when a save fails', async () => {
    renderActions('incubating');
    await click(buttonByText(document.body, 'Peser une récolte'));

    endpoints.harvest.isError.value = true;
    await flushPromises();

    expect(dialog()?.querySelector('[role=alert]')?.textContent).toContain(
      'L’enregistrement a échoué.',
    );
  });
});
