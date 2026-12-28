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
import LandRequestForm from './LandRequestForm.vue';

let mounted: ReturnType<typeof mountComponent> | undefined;

afterEach(() => mounted?.unmount());

const ACTIVITIES = [
  { code: 'gardening', label: 'Jardinage' },
  { code: 'beehives', label: 'Ruches' },
];

const REQUEST = {
  title: 'Un coin de potager',
  description: 'Pour des tomates.',
  minimalSurfaceRequested: 30,
  city: 'Lille',
  activities: ['beehives'],
};

function renderForm(props: Record<string, unknown> = {}) {
  mounted = mountComponent(LandRequestForm, { activityChoices: ACTIVITIES, ...props });
  return mounted.element;
}

describe('LandRequestForm', () => {
  it('says nothing before the person acts, then words every missing field on submit', async () => {
    const onSubmit = vi.fn();
    const form = renderForm({ onSubmit });
    expect(fieldMessages(form)).toEqual([]);

    await submitForm(form);

    expect(onSubmit).not.toHaveBeenCalled();
    expect(fieldMessages(form)).toEqual(
      expect.arrayContaining([
        'Donnez un titre à votre recherche.',
        'Décrivez ce que vous cherchez.',
        'Indiquez la ville.',
      ]),
    );
  });

  it('emits the input of a filled form, with the activities chosen', async () => {
    const onSubmit = vi.fn();
    const form = renderForm({ onSubmit, mode: 'edit', initialValues: REQUEST });

    await fill(fieldByLabel(form, 'Titre'), ' Un potager partagé ');
    await click(form.querySelector('[data-activity=gardening]'));
    await submitForm(form);

    expect(onSubmit).toHaveBeenCalledWith({
      ...REQUEST,
      title: 'Un potager partagé',
      activities: ['beehives', 'gardening'],
    });
  });

  it('lists the activities it is given, with their labels', () => {
    const form = renderForm();
    const labels = [...form.querySelectorAll('fieldset label')].map((label) =>
      label.textContent?.trim(),
    );
    expect(labels).toEqual(['Jardinage', 'Ruches']);
  });

  it('shows what the API refused under its field, once the screen gives it', async () => {
    const fieldErrors = ref<Record<string, string>>();
    const Screen = defineComponent(
      () => () =>
        h(LandRequestForm, {
          activityChoices: ACTIVITIES,
          initialValues: REQUEST,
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

  it('drops what the API refused once the field is fixed, and submits again', async () => {
    const onSubmit = vi.fn();
    const fieldErrors = ref<Record<string, string>>();
    const Screen = defineComponent(
      () => () =>
        h(LandRequestForm, {
          activityChoices: ACTIVITIES,
          initialValues: REQUEST,
          fieldErrors: fieldErrors.value,
          onSubmit,
        }),
    );
    mounted = mountComponent(Screen);
    fieldErrors.value = { city: 'Cette ville est inconnue.' };
    await flushPromises();

    // The refused value is still there: the form does not send it again.
    await submitForm(mounted.element);
    expect(onSubmit).not.toHaveBeenCalled();

    await fill(fieldByLabel(mounted.element, 'Ville'), 'Roubaix');
    expect(fieldMessages(mounted.element)).toEqual([]);

    await submitForm(mounted.element);
    expect(onSubmit).toHaveBeenCalledWith({ ...REQUEST, city: 'Roubaix' });
  });
});
