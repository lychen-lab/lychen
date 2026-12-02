// @vitest-environment jsdom
import { flushPromises, mount } from '@vue/test-utils';
import { describe, expect, it } from 'vitest';

import { toDayInputValue } from '@lychen/typescript-myko/form/dayInput';
import { configDefault } from '@lychen/vue-i18n/configs/ConfigDefault';
import { createI18n } from '@lychen/vue-i18n/configs/createI18n';

import { enterNumber, fieldByLabel } from '../form-field/formTestHelpers';
import MushroomLogHarvestForm from './MushroomLogHarvestForm.vue';

function renderForm(props: { errorMessage?: string } = {}) {
  return mount(MushroomLogHarvestForm, {
    props,
    global: { plugins: [createI18n({ ...configDefault(), locale: 'fr-FR' })] },
  });
}

async function submit(wrapper: ReturnType<typeof renderForm>) {
  await wrapper.get('form').trigger('submit');
  await flushPromises();
}

describe('MushroomLogHarvestForm', () => {
  it('weighs a harvest in two steps: the weight, then the button, for today', async () => {
    const wrapper = renderForm();

    await enterNumber(wrapper, 'Poids (g)', '350');
    await submit(wrapper);

    const input = wrapper.emitted<[{ weightGrams: number; harvestedAt: Date }]>('submit')?.[0]?.[0];
    expect(input?.weightGrams).toBe(350);
    expect(input && toDayInputValue(input.harvestedAt)).toBe(toDayInputValue(new Date()));
  });

  it('does not submit without a weight, and says so', async () => {
    const wrapper = renderForm();

    await submit(wrapper);

    expect(wrapper.emitted('submit')).toBeUndefined();
    expect(wrapper.text()).toContain('Indiquez le poids en grammes.');
  });

  it('refuses a day in the future', async () => {
    const wrapper = renderForm();
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);

    await enterNumber(wrapper, 'Poids (g)', '350');
    await fieldByLabel(wrapper, 'Jour de la récolte').setValue(toDayInputValue(tomorrow));
    await submit(wrapper);

    expect(wrapper.emitted('submit')).toBeUndefined();
    expect(wrapper.text()).toContain('Le jour ne peut pas être dans le futur.');
  });

  it('shows what the API answered when it refused', () => {
    const wrapper = renderForm({ errorMessage: 'Cette bûche est retirée.' });

    expect(wrapper.get('[role=alert]').text()).toBe('Cette bûche est retirée.');
  });
});
