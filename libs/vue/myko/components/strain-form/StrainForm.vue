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

import type { FungusSpecies } from '@lychen/typescript-front-model-business/mushroom/FungusSpecies';
import type { Strain, StrainInput } from '@lychen/typescript-front-model-business/mushroom/Strain';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import { Button } from '@lychen/vue-components-core/button';
import { Form } from '@lychen/vue-components-core/form';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';

import type { FormValues } from '../form-field/fieldSchemas';
import { useSpeciesLabels } from '../../composables/use-species-labels/useSpeciesLabels';
import FormFieldSelect from '../form-field/FormFieldSelect.vue';
import FormFieldText from '../form-field/FormFieldText.vue';
import FormFieldTextarea from '../form-field/FormFieldTextarea.vue';
import { TRANSLATION_KEY, messages } from './i18n';
import { strainFormSchema } from './strainFormSchema';

/**
 * The form to create or edit a strain: the species (from the reference data, named in the current
 * language), the name or reference (`M3782`), an optional supplier and notes. It emits the
 * `StrainInput` to send: the screen owns the request (`submitting`, `errorMessage`). To edit, give
 * the strain as `initialValues` and `mode="edit"`.
 */
const props = defineProps<{
  fungusSpecies: WithRequired<FungusSpecies, 'id'>[];
  /** `create` unless it says `edit`. */
  mode?: 'create' | 'edit';
  initialValues?: Pick<Strain, 'fungusSpecies' | 'name' | 'supplier' | 'notes'>;
  /** A request is running: the button waits. */
  submitting?: boolean;
  /** What the API answered when it refused, already worded for the person. */
  errorMessage?: string;
}>();

const emit = defineEmits<{ submit: [input: StrainInput] }>();

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });
const { fungusSpeciesLabel } = useSpeciesLabels();

const schema = strainFormSchema(t);

const defaultValues: FormValues<typeof schema> = {
  fungusSpecies: props.initialValues?.fungusSpecies?.id ?? '',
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
    .map((species) => ({ value: species.id, label: fungusSpeciesLabel(species) }))
    .sort((first, second) => first.label.localeCompare(second.label)),
);

defineExpose({ reset: () => form.reset() });
</script>
