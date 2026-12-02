// @vitest-environment jsdom
import { afterEach, describe, expect, it, vi } from 'vitest';

import {
  chooseOption,
  click,
  enterNumber,
  fieldByLabel,
  mountComponent,
  setValue,
  submitForm,
} from '../../testing/dom';
import MushroomLogBatchForm from './MushroomLogBatchForm.vue';

let mounted: ReturnType<typeof mountComponent> | undefined;

afterEach(() => mounted?.unmount());

function renderForm(onSubmit = vi.fn()) {
  mounted = mountComponent(MushroomLogBatchForm, {
    zones: [{ id: 'zone-1', name: 'Sous-bois' }],
    woodSpecies: [{ id: 'wood-1', code: 'oak' }],
    strains: [{ id: 'strain-1', name: 'M3782' }],
    onSubmit,
  });
  return mounted.element;
}

function preview(form: HTMLElement) {
  return form.querySelector('[aria-live]')?.textContent ?? '';
}

function submitButton(form: HTMLElement) {
  return form.querySelector('button[type=submit]')?.textContent?.trim();
}

describe('MushroomLogBatchForm', () => {
  it('asks for a count before it shows any label', () => {
    const form = renderForm();

    expect(preview(form)).toBe('Indiquez le nombre de bûches pour voir leurs étiquettes.');
    expect(submitButton(form)).toBe('Créer la série');
  });

  it('shows the first and the last label it will make, and how many', async () => {
    const form = renderForm();

    await enterNumber(form, 'Nombre', '40');

    expect(preview(form)).toContain('B-001');
    expect(preview(form)).toContain('B-040');
    expect(submitButton(form)).toBe('Créer 40 bûches');
  });

  it('follows the numbering: its prefix, its first number and its digits', async () => {
    const form = renderForm();

    await setValue(fieldByLabel(form, 'Début de l’étiquette'), 'T');
    await enterNumber(form, 'Premier numéro', '12');
    await enterNumber(form, 'Chiffres', '2');
    await enterNumber(form, 'Nombre', '3');

    expect(preview(form)).toContain('T12');
    expect(preview(form)).toContain('T14');
    expect(submitButton(form)).toBe('Créer 3 bûches');
  });

  it('says a single log in the singular, with its one label', async () => {
    const form = renderForm();

    await enterNumber(form, 'Nombre', '1');

    expect(preview(form)).toContain('B-001');
    expect(preview(form)).not.toContain('→');
    expect(submitButton(form)).toBe('Créer 1 bûche');
  });

  it('does not submit without a zone, and says so', async () => {
    const onSubmit = vi.fn();
    const form = renderForm(onSubmit);

    await enterNumber(form, 'Nombre', '5');
    await submitForm(form);

    expect(onSubmit).not.toHaveBeenCalled();
    expect(form.textContent).toContain('Choisissez une zone.');
  });

  it('only asks for an inoculation while the switch is on', async () => {
    const form = renderForm();
    expect(form.textContent).not.toContain('Souche');

    await click(form.querySelector('button[role=switch]'));
    expect(form.textContent).toContain('Souche');

    await click(form.querySelector('button[role=switch]'));
    expect(form.textContent).not.toContain('Souche');
  });

  it('submits the series: its numbering and its zone, without inoculation', async () => {
    const onSubmit = vi.fn();
    const form = renderForm(onSubmit);

    await enterNumber(form, 'Nombre', '5');
    await chooseOption(form, 'Zone', 'Sous-bois');
    await submitForm(form);

    expect(onSubmit).toHaveBeenCalledTimes(1);
    expect(onSubmit.mock.calls[0]?.[0]).toMatchObject({
      prefix: 'B-',
      startNumber: 1,
      count: 5,
      digits: 3,
      zone: { id: 'zone-1' },
    });
    expect(onSubmit.mock.calls[0]?.[0].inoculation).toBeUndefined();
  });

  it('inoculates the whole series once the switch is on and a strain is chosen', async () => {
    const onSubmit = vi.fn();
    const form = renderForm(onSubmit);

    await enterNumber(form, 'Nombre', '5');
    await chooseOption(form, 'Zone', 'Sous-bois');
    await click(form.querySelector('button[role=switch]'));
    await chooseOption(form, 'Souche', 'M3782');
    await submitForm(form);

    expect(onSubmit.mock.calls[0]?.[0].inoculation).toMatchObject({
      strain: { id: 'strain-1' },
      method: 'dowels',
    });
  });

  it('does not inoculate the series when the switch is turned back off', async () => {
    const onSubmit = vi.fn();
    const form = renderForm(onSubmit);

    await enterNumber(form, 'Nombre', '5');
    await chooseOption(form, 'Zone', 'Sous-bois');
    await click(form.querySelector('button[role=switch]'));
    await chooseOption(form, 'Souche', 'M3782');
    await click(form.querySelector('button[role=switch]'));
    await submitForm(form);

    expect(onSubmit).toHaveBeenCalledTimes(1);
    expect(onSubmit.mock.calls[0]?.[0].inoculation).toBeUndefined();
  });
});
