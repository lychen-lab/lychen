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

/** Picks an option of a select, as a person does. */
async function change(element: Element | null | undefined, value: string) {
  const select = element as HTMLSelectElement;
  select.value = value;
  select.dispatchEvent(new Event('change', { bubbles: true }));
  await flushPromises();
}

afterEach(() => mounted?.unmount());

const ACTIVITIES = [
  { code: 'gardening', label: 'Jardinage' },
  { code: 'beehives', label: 'Ruches' },
];

/** What the form gives for details left unsaid. */
const NO_DETAILS = {
  postalCode: null,
  areaType: null,
  sunExposure: null,
  soilType: null,
  compensation: null,
  waterAccess: null,
  toolsAvailable: null,
  storageAvailable: null,
  accessibleForReducedMobility: null,
  rules: [],
  availableFrom: null,
  availableUntil: null,
};

const PROPOSAL = {
  title: 'Potager',
  description: 'Un grand terrain.',
  surfaceTotal: 300,
  surfaceToShare: 120,
  city: 'Lille',
  altitude: 20,
  activities: ['beehives'],
};

function renderForm(props: Record<string, unknown> = {}) {
  mounted = mountComponent(LandProposalForm, { activityChoices: ACTIVITIES, ...props });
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
      ...NO_DETAILS,
      title: 'Potager partagé',
      activities: ['beehives', 'gardening'],
    });
  });

  it('emits the details, the rules one per line, and gives back those of the proposal it edits', async () => {
    const onSubmit = vi.fn();
    const form = renderForm({
      onSubmit,
      mode: 'edit',
      initialValues: {
        ...PROPOSAL,
        areaType: 'orchard',
        waterAccess: false,
        rules: ['Pas de feu.'],
        availableFrom: '2027-03-01',
      },
    });
    expect((fieldByLabel(form, 'Type d’espace') as HTMLSelectElement).value).toBe('orchard');
    expect((fieldByLabel(form, 'Accès à l’eau') as HTMLSelectElement).value).toBe('no');

    await fill(fieldByLabel(form, 'Code postal'), '59000');
    await change(fieldByLabel(form, 'Ensoleillement'), 'full_sun');
    await change(fieldByLabel(form, 'Accès à l’eau'), 'yes');
    await change(fieldByLabel(form, 'Type d’espace'), '');
    await fill(fieldByLabel(form, 'Règles du lieu'), 'Pas de feu.\n\n  Refermer le portail.  ');
    await fill(fieldByLabel(form, 'Disponible jusqu’au'), '2027-10-31');
    await submitForm(form);

    expect(onSubmit).toHaveBeenCalledWith({
      ...PROPOSAL,
      ...NO_DETAILS,
      postalCode: '59000',
      sunExposure: 'full_sun',
      waterAccess: true,
      rules: ['Pas de feu.', 'Refermer le portail.'],
      availableFrom: '2027-03-01',
      availableUntil: '2027-10-31',
    });
  });

  it('refuses a postal code that is not 5 digits, and a period that ends before it starts', async () => {
    const onSubmit = vi.fn();
    const form = renderForm({ onSubmit, initialValues: PROPOSAL });

    await fill(fieldByLabel(form, 'Code postal'), '590');
    await fill(fieldByLabel(form, 'Disponible à partir du'), '2027-10-31');
    await fill(fieldByLabel(form, 'Disponible jusqu’au'), '2027-03-01');
    await submitForm(form);

    expect(onSubmit).not.toHaveBeenCalled();
    expect(fieldMessages(form)).toEqual(
      expect.arrayContaining([
        'Un code postal a 5 chiffres.',
        'La fin de la disponibilité précède son début.',
      ]),
    );
  });

  it('lists the activities it is given, with their labels', () => {
    const form = renderForm();
    const labels = [...form.querySelectorAll('label')]
      .filter((label) => label.querySelector('[data-activity]'))
      .map((label) => label.textContent?.trim());
    expect(labels).toEqual(['Jardinage', 'Ruches']);
  });

  it('shows what the API refused under its field, once the screen gives it', async () => {
    const fieldErrors = ref<Record<string, string>>();
    const Screen = defineComponent(
      () => () =>
        h(LandProposalForm, {
          activityChoices: ACTIVITIES,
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

  it('drops what the API refused once the field is fixed, and submits again', async () => {
    const onSubmit = vi.fn();
    const fieldErrors = ref<Record<string, string>>();
    const Screen = defineComponent(
      () => () =>
        h(LandProposalForm, {
          activityChoices: ACTIVITIES,
          initialValues: PROPOSAL,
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
    expect(onSubmit).toHaveBeenCalledWith({ ...PROPOSAL, ...NO_DETAILS, city: 'Roubaix' });
  });
});
