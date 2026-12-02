// @vitest-environment jsdom
import { flushPromises, mount } from '@vue/test-utils';
import { describe, expect, it } from 'vitest';

import { configDefault } from '@lychen/vue-i18n/configs/ConfigDefault';
import { createI18n } from '@lychen/vue-i18n/configs/createI18n';

import { fieldByLabel } from '../form-field/formTestHelpers';
import MushroomLogJournalEntryForm from './MushroomLogJournalEntryForm.vue';

function renderForm(props: { errorMessage?: string } = {}) {
  return mount(MushroomLogJournalEntryForm, {
    props,
    global: { plugins: [createI18n({ ...configDefault(), locale: 'fr-FR' })] },
  });
}

async function chooseKind(wrapper: ReturnType<typeof renderForm>, label: string) {
  await wrapper
    .findAll('button')
    .find((button) => button.text() === label)!
    .trigger('click');
}

async function submit(wrapper: ReturnType<typeof renderForm>) {
  await wrapper.get('form').trigger('submit');
  await flushPromises();
}

/** What the form emitted the first time it was submitted. */
function submitted(wrapper: ReturnType<typeof renderForm>) {
  return wrapper.emitted<[{ kind: string; text?: string }]>('submit')?.[0]?.[0];
}

describe('MushroomLogJournalEntryForm', () => {
  it('writes a soaking in two taps: the chip, then the button', async () => {
    const wrapper = renderForm();

    await chooseKind(wrapper, 'Trempage');
    await submit(wrapper);

    expect(submitted(wrapper)?.kind).toBe('soaking');
    expect(submitted(wrapper)?.text).toBeUndefined();
  });

  it('does not submit without a kind, and says so', async () => {
    const wrapper = renderForm();

    await submit(wrapper);

    expect(wrapper.emitted('submit')).toBeUndefined();
    expect(wrapper.text()).toContain('Choisissez un type.');
  });

  it('asks for a text for a note, and takes it', async () => {
    const wrapper = renderForm();

    await chooseKind(wrapper, 'Note');
    expect(wrapper.text()).toContain('Texte');
    expect(wrapper.text()).not.toContain('Texte (facultatif)');

    await submit(wrapper);
    expect(wrapper.emitted('submit')).toBeUndefined();
    expect(wrapper.text()).toContain('Écrivez un texte pour ce type d’entrée.');

    await fieldByLabel(wrapper, 'Texte').setValue('  Des primordia au bout !  ');
    await submit(wrapper);

    expect(submitted(wrapper)).toMatchObject({ kind: 'note', text: 'Des primordia au bout !' });
  });

  it('does not offer the change of state: only the API writes it', () => {
    const wrapper = renderForm();

    expect(wrapper.text()).not.toContain('Changement d’état');
  });

  it('shows what the API answered when it refused', () => {
    const wrapper = renderForm({ errorMessage: 'Cette bûche est retirée.' });

    expect(wrapper.get('[role=alert]').text()).toBe('Cette bûche est retirée.');
  });
});
