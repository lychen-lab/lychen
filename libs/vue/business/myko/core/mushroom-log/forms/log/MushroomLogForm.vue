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
      :options="zones.map((zone) => ({ value: zone.uuid, label: zone.name ?? '' }))"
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
import type * as z from 'zod';

import { Button } from '@lychen/vue-components-core/button';
import { Form } from '@lychen/vue-components-core/form';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';

import type { FormValues } from '../../../common/forms/fields/fieldSchemas';
import { useSpeciesLabels } from '../../../species/i18n/useSpeciesLabels';
import FormFieldNumber from '../../../common/forms/fields/FormFieldNumber.vue';
import FormFieldSelect from '../../../common/forms/fields/FormFieldSelect.vue';
import FormFieldText from '../../../common/forms/fields/FormFieldText.vue';
import FormFieldTextarea from '../../../common/forms/fields/FormFieldTextarea.vue';
import { TRANSLATION_KEY, messages } from './i18n';
import { mushroomLogFormSchema } from './mushroomLogFormSchema';

/**
 * The form to create or edit a log: the label (`B-012`) and the zone, required, then the wood
 * species, the cutting day, the diameter, the length and notes. It emits the log
 * (`mushroomLogFormSchema`): the screen owns the request (`submitting`, `errorMessage`) and gives what the API refused
 * field by field (`fieldErrors`, such as a label already used). To edit, give the log as
 * `initialValues` and `mode="edit"`.
 */
type MushroomLogFormOutput = z.output<ReturnType<typeof mushroomLogFormSchema>>;

const props = defineProps<{
  zones: { uuid: string; name?: string | null }[];
  woodSpecies: { uuid: string; code?: string | null; scientificName?: string | null }[];
  /** `create` unless it says `edit`. */
  mode?: 'create' | 'edit';
  initialValues?: {
    label?: string | null;
    /** The uuid of the zone. */
    zone?: string | null;
    /** The uuid of the wood species. */
    woodSpecies?: string | null;
    /** A day, `2026-03-12`. */
    cutAt?: string | null;
    diameterCm?: number | null;
    lengthCm?: number | null;
    notes?: string | null;
  };
  /** A request is running: the button waits. */
  submitting?: boolean;
  /** What the API answered when it refused, already worded for the person. */
  errorMessage?: string;
  /**
   * What the API refused, by field, already worded: each shows on its field until the next change.
   */
  fieldErrors?: Partial<Record<keyof MushroomLogFormOutput, string>>;
}>();

const emit = defineEmits<{ submit: [input: MushroomLogFormOutput] }>();

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });
const { woodSpeciesLabel } = useSpeciesLabels();

const initial = props.initialValues;
const schema = mushroomLogFormSchema(t);

const defaultValues: FormValues<typeof schema> = {
  label: initial?.label ?? '',
  zone: initial?.zone ?? '',
  woodSpecies: initial?.woodSpecies ?? null,
  cutAt: initial?.cutAt ?? '',
  diameterCm: initial?.diameterCm ?? undefined,
  lengthCm: initial?.lengthCm ?? undefined,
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
    .map((species) => ({ value: species.uuid, label: woodSpeciesLabel(species) }))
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
