<template>
  <Form
    :form="form"
    class="flex flex-col gap-4"
  >
    <FormFieldNumber
      name="weightGrams"
      :label="t('weight_label')"
    />
    <FormFieldText
      name="harvestedAt"
      type="date"
      :label="t('day_label')"
      :max="toDayInputValue(new Date())"
    />
    <FormFieldText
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
      :label="t('submit')"
      :loading="submitting"
    />
  </Form>
</template>

<script lang="ts" setup>
import { useForm } from '@tanstack/vue-form';

import type { HarvestInput } from '@lychen/typescript-front-model-business/mushroom/Harvest';
import { toDayInputValue } from '@lychen/typescript-myko/form/dayInput';
import { Button } from '@lychen/vue-components-core/button';
import { Form } from '@lychen/vue-components-core/form';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';

import type { FormValues } from '../form-field/fieldSchemas';
import FormFieldNumber from '../form-field/FormFieldNumber.vue';
import FormFieldText from '../form-field/FormFieldText.vue';
import { harvestFormSchema } from './harvestFormSchema';
import { TRANSLATION_KEY, messages } from './i18n';

/**
 * The form to weigh a harvest: the weight in grams, the day (today by default, never after today)
 * and optional notes. It emits the `HarvestInput`; the screen adds the log, owns the request
 * (`submitting`, `errorMessage`) and calls `reset()` once the harvest is saved.
 */
defineProps<{
  /** A request is running: the button waits. */
  submitting?: boolean;
  /** What the API answered when it refused, already worded for the person. */
  errorMessage?: string;
}>();

const emit = defineEmits<{ submit: [input: HarvestInput] }>();

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });

const schema = harvestFormSchema(t);

// Today, computed again on reset: the sheet may open the next day.
function startValues(): FormValues<typeof schema> {
  return { weightGrams: undefined, harvestedAt: toDayInputValue(new Date()), notes: '' };
}

const form = useForm({
  defaultValues: startValues(),
  validators: { onChange: schema },
  onSubmit: ({ value }) => emit('submit', schema.parse(value)),
});

defineExpose({ reset: () => form.reset(startValues()) });
</script>
