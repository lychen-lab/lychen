<template>
  <Form
    :form="form"
    class="flex flex-col gap-4"
  >
    <FormFieldSelect
      name="fungusSpecies"
      :label="t('species_label')"
      :placeholder="t('species_placeholder')"
      :options="speciesOptions"
    />
    <FormFieldText
      name="name"
      :label="t('name_label')"
      :placeholder="t('name_placeholder')"
    />
    <FormFieldText
      name="supplier"
      :label="t('supplier_label')"
    />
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
import { computed } from 'vue';
import type * as z from 'zod';

import { Button } from '@lychen/vue-components-core/button';
import { Form } from '@lychen/vue-components-core/form';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';

import type { FormValues } from '../../common/forms/fields/fieldSchemas';
import { useSpeciesLabels } from '../../species/i18n/useSpeciesLabels';
import FormFieldSelect from '../../common/forms/fields/FormFieldSelect.vue';
import FormFieldText from '../../common/forms/fields/FormFieldText.vue';
import FormFieldTextarea from '../../common/forms/fields/FormFieldTextarea.vue';
import { TRANSLATION_KEY, messages } from './i18n';
import { strainFormSchema } from './strainFormSchema';

/**
 * The form to create or edit a strain: the species (from the reference data, named in the current
 * language), the name or reference (`M3782`), an optional supplier and notes. It emits the
 * strain (`strainFormSchema`): the screen owns the request (`submitting`, `errorMessage`). To edit, give
 * the strain as `initialValues` and `mode="edit"`.
 */
const props = defineProps<{
  fungusSpecies: { uuid: string; code?: string | null; scientificName?: string | null }[];
  /** `create` unless it says `edit`. */
  mode?: 'create' | 'edit';
  initialValues?: {
    /** The uuid of the species. */
    fungusSpecies?: string | null;
    name?: string | null;
    supplier?: string | null;
    notes?: string | null;
  };
  /** A request is running: the button waits. */
  submitting?: boolean;
  /** What the API answered when it refused, already worded for the person. */
  errorMessage?: string;
}>();

const emit = defineEmits<{ submit: [input: z.output<ReturnType<typeof strainFormSchema>>] }>();

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });
const { fungusSpeciesLabel } = useSpeciesLabels();

const schema = strainFormSchema(t);

const defaultValues: FormValues<typeof schema> = {
  fungusSpecies: props.initialValues?.fungusSpecies ?? '',
  name: props.initialValues?.name ?? '',
  supplier: props.initialValues?.supplier ?? '',
  notes: props.initialValues?.notes ?? '',
};

const form = useForm({
  defaultValues,
  validators: { onChange: schema },
  onSubmit: ({ value }) => emit('submit', schema.parse(value)),
});

// By their name in the current language: the list is long, and alphabetical is how people look.
const speciesOptions = computed(() =>
  props.fungusSpecies
    .map((species) => ({ value: species.uuid, label: fungusSpeciesLabel(species) }))
    .sort((first, second) => first.label.localeCompare(second.label)),
);

defineExpose({ reset: () => form.reset() });
</script>
