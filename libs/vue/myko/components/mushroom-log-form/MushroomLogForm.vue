<template>
  <Form
    :form="form"
    class="flex flex-col gap-4"
  >
    <FormFieldText
      name="label"
      :label="t('label_label')"
      :placeholder="t('label_placeholder')"
      autocapitalize="characters"
    />
    <FormFieldSelect
      name="zone"
      :label="t('zone_label')"
      :placeholder="t('zone_placeholder')"
      :options="zones.map((zone) => ({ value: zone.id, label: zone.name }))"
      :description="zones.length === 0 ? t('zone_none') : undefined"
    />
    <FormFieldSelect
      name="woodSpecies"
      :label="t('wood_label')"
      :placeholder="t('wood_none')"
      :options="woodSpeciesOptions"
    />
    <FormFieldText
      name="cutAt"
      type="date"
      :label="t('cut_label')"
    />
    <div class="grid grid-cols-2 gap-3">
      <FormFieldNumber
        name="diameterCm"
        :label="t('diameter_label')"
      />
      <FormFieldNumber
        name="lengthCm"
        :label="t('length_label')"
      />
    </div>
    <FormFieldTextarea
      name="notes"
      :label="t('notes_label')"
    />

    <p
      v-if="errorMessage"
      role="alert"
      class="text-sm text-negative"
    >
      {{ errorMessage }}
    </p>

    <Button
      type="submit"
      class="w-full"
      :label="mode === 'edit' ? t('submit_edit') : t('submit_create')"
      :loading="submitting"
    />
  </Form>
</template>

<script lang="ts" setup>
import { useForm } from '@tanstack/vue-form';
import { computed, watch } from 'vue';

import type {
  MushroomLog,
  MushroomLogInput,
} from '@lychen/typescript-front-model-business/mushroom/MushroomLog';
import type { WoodSpecies } from '@lychen/typescript-front-model-business/mushroom/WoodSpecies';
import type { Zone } from '@lychen/typescript-front-model-business/mushroom/Zone';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import { toDayInputValue } from '@lychen/typescript-myko/form/dayInput';
import { Button } from '@lychen/vue-components-core/button';
import { Form } from '@lychen/vue-components-core/form';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';

import type { FormValues } from '../form-field/fieldSchemas';
import { useSpeciesLabels } from '../../composables/use-species-labels/useSpeciesLabels';
import FormFieldNumber from '../form-field/FormFieldNumber.vue';
import FormFieldSelect from '../form-field/FormFieldSelect.vue';
import FormFieldText from '../form-field/FormFieldText.vue';
import FormFieldTextarea from '../form-field/FormFieldTextarea.vue';
import { TRANSLATION_KEY, messages } from './i18n';
import { mushroomLogFormSchema } from './mushroomLogFormSchema';

/**
 * The form to create or edit a log: the label (`B-012`) and the zone, required, then the wood
 * species, the cutting day, the diameter, the length and notes. It emits the `MushroomLogInput` to
 * send: the screen owns the request (`submitting`, `errorMessage`) and gives what the API refused
 * field by field (`fieldErrors`, such as a label already used). To edit, give the log as
 * `initialValues` and `mode="edit"`.
 */
const props = defineProps<{
  zones: WithRequired<Zone, 'id' | 'name'>[];
  woodSpecies: WithRequired<WoodSpecies, 'id'>[];
  /** `create` unless it says `edit`. */
  mode?: 'create' | 'edit';
  initialValues?: Pick<
    MushroomLog,
    'label' | 'zone' | 'woodSpecies' | 'cutAt' | 'diameterCm' | 'lengthCm' | 'notes'
  >;
  /** A request is running: the button waits. */
  submitting?: boolean;
  /** What the API answered when it refused, already worded for the person. */
  errorMessage?: string;
  /**
   * What the API refused, by field, already worded: each shows on its field until the next change.
   */
  fieldErrors?: Partial<Record<keyof MushroomLogInput, string>>;
}>();

const emit = defineEmits<{ submit: [input: MushroomLogInput] }>();

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });
const { woodSpeciesLabel } = useSpeciesLabels();

const initial = props.initialValues;
const schema = mushroomLogFormSchema(t);

const defaultValues: FormValues<typeof schema> = {
  label: initial?.label ?? '',
  zone: initial?.zone?.id ?? '',
  woodSpecies: initial?.woodSpecies?.id ?? null,
  cutAt: initial?.cutAt ? toDayInputValue(initial.cutAt) : '',
  diameterCm: initial?.diameterCm,
  lengthCm: initial?.lengthCm,
  notes: initial?.notes ?? '',
};

const form = useForm({
  defaultValues,
  validators: { onChange: schema },
  onSubmit: ({ value }) => emit('submit', schema.parse(value)),
});

// "None" first, then the species by their name in the current language, alphabetically.
const woodSpeciesOptions = computed(() => [
  { value: null, label: t('wood_none') },
  ...props.woodSpecies
    .map((species) => ({ value: species.id, label: woodSpeciesLabel(species) }))
    .sort((first, second) => first.label.localeCompare(second.label)),
]);

// Where TanStack Form keeps a server's errors (`onServer`), as coming from the form: its next
// check, on any change, clears them.
watch(
  () => props.fieldErrors,
  (errors = {}) => {
    for (const name of Object.keys(defaultValues) as (keyof typeof defaultValues)[]) {
      form.setFieldMeta(name, (meta) => ({
        ...meta,
        errorMap: { ...meta.errorMap, onServer: errors[name] },
        errorSourceMap: { ...meta.errorSourceMap, onServer: 'form' },
      }));
    }
  },
);
</script>
