// @vitest-environment jsdom
import { afterEach, describe, expect, it, vi } from 'vitest';
import { defineComponent, h, ref } from 'vue';
import {
  click,
  fieldByLabel,
  fieldMessages,
  fill,
  flushPromises,
  mountComponent,
  submitForm,
} from '../../testing/dom';
import LandProposalForm from './LandProposalForm.vue';

let mounted: ReturnType<typeof mountComponent> | undefined;

afterEach(() => mounted?.unmount());

const ACTIVITIES = [
  { id: 'a-1', code: 'gardening' },
  { id: 'a-2', code: 'beehives' },
  { id: 'a-3', code: 'stargazing' },
];

const PROPOSAL = {
  title: 'Potager',
  description: 'Un grand terrain.',
  surfaceTotal: 300,
  surfaceToShare: 120,
  city: 'Lille',
  altitude: 20,
  activityCodes: ['beehives'],
};

function renderForm(props: Record<string, unknown> = {}) {
  mounted = mountComponent(LandProposalForm, { activities: ACTIVITIES, ...props });
  return mounted.element;
}

describe('LandProposalForm', () => {
  it('says nothing before the person acts, then words every missing field on submit', async () => {
    const onSubmit = vi.fn();
    const form = renderForm({ onSubmit });
    expect(fieldMessages(form)).toEqual([]);

    await submitForm(form);

    expect(onSubmit).not.toHaveBeenCalled();
    expect(fieldMessages(form)).toEqual(
      expect.arrayContaining([
        'Donnez un titre à votre espace.',
        'Décrivez votre espace.',
        'Indiquez la ville.',
      ]),
    );
  });

  it('emits the input of a filled form, with the activities chosen', async () => {
    const onSubmit = vi.fn();
    const form = renderForm({ onSubmit, mode: 'edit', initialValues: PROPOSAL });

    await fill(fieldByLabel(form, 'Titre'), ' Potager partagé ');
    await click(form.querySelector('[data-activity=gardening]'));
    await submitForm(form);

    expect(onSubmit).toHaveBeenCalledWith({
      ...PROPOSAL,
      title: 'Potager partagé',
      activityCodes: ['beehives', 'gardening'],
    });
  });

  it('labels the activities it knows, and shows the code of the others', () => {
    const form = renderForm();
    const labels = [...form.querySelectorAll('fieldset label')].map((label) =>
      label.textContent?.trim(),
    );
    expect(labels).toEqual(['Jardinage', 'Ruches', 'stargazing']);
  });

  it('shows what the API refused under its field, once the screen gives it', async () => {
    const fieldErrors = ref<Record<string, string>>();
    const Screen = defineComponent(
      () => () =>
        h(LandProposalForm, {
          activities: ACTIVITIES,
          initialValues: PROPOSAL,
          fieldErrors: fieldErrors.value,
        }),
    );
    mounted = mountComponent(Screen);
    expect(fieldMessages(mounted.element)).toEqual([]);

    // A 422 comes back after the submit.
    fieldErrors.value = { city: 'Cette ville est inconnue.' };
    await flushPromises();

    expect(fieldMessages(mounted.element)).toEqual(['Cette ville est inconnue.']);
  });
});
