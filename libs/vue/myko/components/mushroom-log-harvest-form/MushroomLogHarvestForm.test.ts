// @vitest-environment jsdom
import { afterEach, describe, expect, it, vi } from 'vitest';

import { toDayInputValue } from '@lychen/typescript-myko/form/dayInput';

import { enterNumber, fieldByLabel, mountComponent, setValue, submitForm } from '../../testing/dom';
import MushroomLogHarvestForm from './MushroomLogHarvestForm.vue';

let mounted: ReturnType<typeof mountComponent> | undefined;

afterEach(() => mounted?.unmount());

function renderForm(props: Record<string, unknown> = {}) {
  mounted = mountComponent(MushroomLogHarvestForm, props);
  return mounted.element;
}

describe('MushroomLogHarvestForm', () => {
  it('weighs a harvest in two steps: the weight, then the button, for today', async () => {
    const onSubmit = vi.fn();
    const form = renderForm({ onSubmit });

    await enterNumber(form, 'Poids (g)', '350');
    await submitForm(form);

    expect(onSubmit).toHaveBeenCalledTimes(1);
    const input = onSubmit.mock.calls[0]?.[0];
    expect(input.weightGrams).toBe(350);
    expect(toDayInputValue(input.harvestedAt)).toBe(toDayInputValue(new Date()));
  });

  it('does not submit without a weight, and says so', async () => {
    const onSubmit = vi.fn();
    const form = renderForm({ onSubmit });

    await submitForm(form);

    expect(onSubmit).not.toHaveBeenCalled();
    expect(form.textContent).toContain('Indiquez le poids en grammes.');
  });

  it('refuses a day in the future', async () => {
    const onSubmit = vi.fn();
    const form = renderForm({ onSubmit });
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);

    await enterNumber(form, 'Poids (g)', '350');
    await setValue(fieldByLabel(form, 'Jour de la récolte'), toDayInputValue(tomorrow));
    await submitForm(form);

    expect(onSubmit).not.toHaveBeenCalled();
    expect(form.textContent).toContain('Le jour ne peut pas être dans le futur.');
  });

  it('shows what the API answered when it refused', () => {
    const form = renderForm({ errorMessage: 'Cette bûche est retirée.' });

    expect(form.querySelector('[role=alert]')?.textContent?.trim()).toBe(
      'Cette bûche est retirée.',
    );
  });
});
