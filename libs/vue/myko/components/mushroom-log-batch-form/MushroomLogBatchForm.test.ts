// @vitest-environment jsdom
import { flushPromises, mount } from '@vue/test-utils';
import { describe, expect, it } from 'vitest';

import { configDefault } from '@lychen/vue-i18n/configs/ConfigDefault';
import { createI18n } from '@lychen/vue-i18n/configs/createI18n';

import { enterNumber, fieldByLabel } from '../form-field/formTestHelpers';
import MushroomLogBatchForm from './MushroomLogBatchForm.vue';

function renderForm() {
  return mount(MushroomLogBatchForm, {
    props: {
      zones: [{ id: 'zone-1', name: 'Sous-bois' }],
      woodSpecies: [{ id: 'wood-1', code: 'oak' }],
      strains: [{ id: 'strain-1', name: 'M3782' }],
    },
    global: { plugins: [createI18n({ ...configDefault(), locale: 'fr-FR' })] },
  });
}

describe('MushroomLogBatchForm', () => {
  it('asks for a count before it shows any label', () => {
    const wrapper = renderForm();

    expect(wrapper.get('[aria-live]').text()).toBe(
      'Indiquez le nombre de bûches pour voir leurs étiquettes.',
    );
    expect(wrapper.get('button[type=submit]').text()).toBe('Créer la série');
  });

  it('shows the first and the last label it will make, and how many', async () => {
    const wrapper = renderForm();

    await enterNumber(wrapper, 'Nombre', '40');

    expect(wrapper.get('[aria-live]').text()).toContain('B-001');
    expect(wrapper.get('[aria-live]').text()).toContain('B-040');
    expect(wrapper.get('button[type=submit]').text()).toBe('Créer 40 bûches');
  });

  it('follows the numbering: its prefix, its first number and its digits', async () => {
    const wrapper = renderForm();

    await fieldByLabel(wrapper, 'Début de l’étiquette').setValue('T');
    await enterNumber(wrapper, 'Premier numéro', '12');
    await enterNumber(wrapper, 'Chiffres', '2');
    await enterNumber(wrapper, 'Nombre', '3');

    expect(wrapper.get('[aria-live]').text()).toContain('T12');
    expect(wrapper.get('[aria-live]').text()).toContain('T14');
    expect(wrapper.get('button[type=submit]').text()).toBe('Créer 3 bûches');
  });

  it('says a single log in the singular, with its one label', async () => {
    const wrapper = renderForm();

    await enterNumber(wrapper, 'Nombre', '1');

    expect(wrapper.get('[aria-live]').text()).toContain('B-001');
    expect(wrapper.get('[aria-live]').text()).not.toContain('→');
    expect(wrapper.get('button[type=submit]').text()).toBe('Créer 1 bûche');
  });

  it('does not submit without a zone, and says so', async () => {
    const wrapper = renderForm();

    await enterNumber(wrapper, 'Nombre', '5');
    await wrapper.get('form').trigger('submit');
    await flushPromises();

    expect(wrapper.emitted('submit')).toBeUndefined();
    expect(wrapper.text()).toContain('Choisissez une zone.');
  });

  it('only asks for an inoculation while the switch is on', async () => {
    const wrapper = renderForm();
    expect(wrapper.text()).not.toContain('Souche');

    await wrapper.get('button[role=switch]').trigger('click');
    expect(wrapper.text()).toContain('Souche');

    await wrapper.get('button[role=switch]').trigger('click');
    expect(wrapper.text()).not.toContain('Souche');
  });
});
