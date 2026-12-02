// @vitest-environment jsdom
import { afterEach, describe, expect, it, vi } from 'vitest';

import {
  buttonByText,
  click,
  fieldByLabel,
  mountComponent,
  setValue,
  submitForm,
} from '../../testing/dom';
import MushroomLogJournalEntryForm from './MushroomLogJournalEntryForm.vue';

let mounted: ReturnType<typeof mountComponent> | undefined;

afterEach(() => mounted?.unmount());

function renderForm(props: Record<string, unknown> = {}) {
  mounted = mountComponent(MushroomLogJournalEntryForm, props);
  return mounted.element;
}

describe('MushroomLogJournalEntryForm', () => {
  it('writes a soaking in two taps: the chip, then the button', async () => {
    const onSubmit = vi.fn();
    const form = renderForm({ onSubmit });

    await click(buttonByText(form, 'Trempage'));
    await submitForm(form);

    expect(onSubmit).toHaveBeenCalledTimes(1);
    expect(onSubmit.mock.calls[0]?.[0].kind).toBe('soaking');
    expect(onSubmit.mock.calls[0]?.[0].text).toBeUndefined();
  });

  it('does not submit without a kind, and says so', async () => {
    const onSubmit = vi.fn();
    const form = renderForm({ onSubmit });

    await submitForm(form);

    expect(onSubmit).not.toHaveBeenCalled();
    expect(form.textContent).toContain('Choisissez un type.');
  });

  it('asks for a text for a note, and takes it', async () => {
    const onSubmit = vi.fn();
    const form = renderForm({ onSubmit });

    await click(buttonByText(form, 'Note'));
    expect(form.textContent).not.toContain('Texte (facultatif)');

    await submitForm(form);
    expect(onSubmit).not.toHaveBeenCalled();
    expect(form.textContent).toContain('Écrivez un texte pour ce type d’entrée.');

    await setValue(fieldByLabel(form, 'Texte'), '  Des primordia au bout !  ');
    await submitForm(form);

    expect(onSubmit.mock.calls[0]?.[0]).toMatchObject({
      kind: 'note',
      text: 'Des primordia au bout !',
    });
  });

  it('offers the kinds a person writes, not the change of state, which only the API writes', () => {
    const chips = [...renderForm().querySelectorAll('button')].map((button) =>
      button.textContent?.trim(),
    );

    expect(chips).toEqual([
      'Trempage',
      'Arrosage',
      'Déplacement',
      'Traitement',
      'Observation',
      'Note',
      'Autre',
      'Ajouter au journal',
    ]);
  });

  it('shows what the API answered when it refused', () => {
    const form = renderForm({ errorMessage: 'Cette bûche est retirée.' });

    expect(form.querySelector('[role=alert]')?.textContent?.trim()).toBe(
      'Cette bûche est retirée.',
    );
  });
});
