// @vitest-environment jsdom
import { afterEach, describe, expect, it, vi } from 'vitest';

import { toDayInputValue } from '@lychen/typescript-myko/form/dayInput';

import {
  chooseOption,
  fieldByLabel,
  mountComponent,
  setValue,
  submitForm,
} from '../../testing/dom';
import MushroomLogInoculationForm from './MushroomLogInoculationForm.vue';

let mounted: ReturnType<typeof mountComponent> | undefined;

afterEach(() => mounted?.unmount());

function renderForm(props: Record<string, unknown> = {}) {
  mounted = mountComponent(MushroomLogInoculationForm, {
    strains: [{ id: 'strain-1', name: 'M3782' }],
    ...props,
  });
  return mounted.element;
}

describe('MushroomLogInoculationForm', () => {
  it('inoculates with a strain: dowels and today by default', async () => {
    const onSubmit = vi.fn();
    const form = renderForm({ onSubmit });

    await chooseOption(form, 'Souche', 'M3782');
    await submitForm(form);

    expect(onSubmit).toHaveBeenCalledTimes(1);
    const input = onSubmit.mock.calls[0]?.[0];
    expect(input).toMatchObject({ strain: { id: 'strain-1' }, method: 'dowels' });
    expect(toDayInputValue(input.inoculatedAt)).toBe(toDayInputValue(new Date()));
  });

  it('does not submit without a strain, and says so', async () => {
    const onSubmit = vi.fn();
    const form = renderForm({ onSubmit });

    await submitForm(form);

    expect(onSubmit).not.toHaveBeenCalled();
    expect(form.textContent).toContain('Choisissez une souche.');
  });

  it('refuses a day in the future', async () => {
    const onSubmit = vi.fn();
    const form = renderForm({ onSubmit });
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);

    await chooseOption(form, 'Souche', 'M3782');
    await setValue(fieldByLabel(form, 'Jour de l’inoculation'), toDayInputValue(tomorrow));
    await submitForm(form);

    expect(onSubmit).not.toHaveBeenCalled();
    expect(form.textContent).toContain('Le jour ne peut pas être dans le futur.');
  });

  it('shows what the API answered when it refused', () => {
    const form = renderForm({ errorMessage: 'Cette bûche est déjà inoculée.' });

    expect(form.querySelector('[role=alert]')?.textContent?.trim()).toBe(
      'Cette bûche est déjà inoculée.',
    );
  });
});
