<template>
  <form
    class="flex flex-col gap-4"
    novalidate
    @submit.prevent="onSubmit"
  >
    <FormFieldNumber
      name="weightGrams"
      :label="t('weight_label')"
      :min="1"
    />
    <FormFieldText
      name="harvestedAt"
      type="date"
      :label="t('day_label')"
      :max="today"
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
  </form>
</template>

<script lang="ts" setup>
import { useForm } from 'vee-validate';
import { ref } from 'vue';

import type { HarvestInput } from '@lychen/typescript-front-model-business/mushroom/Harvest';
import { toDayInputValue } from '@lychen/typescript-myko/form/dayInput';
import { Button } from '@lychen/vue-components-core/button';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';

import { toFormSchema } from '../form-field/fieldSchemas';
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

const today = ref(toDayInputValue(new Date()));

const { handleSubmit, resetForm } = useForm({
  validationSchema: toFormSchema(harvestFormSchema(t)),
  initialValues: { weightGrams: undefined, harvestedAt: today.value, notes: '' },
});

const onSubmit = handleSubmit((input) => emit('submit', input));

// Today again: the sheet may open the next day.
function reset(): void {
  today.value = toDayInputValue(new Date());
  resetForm({ values: { weightGrams: undefined, harvestedAt: today.value, notes: '' } });
}

defineExpose({ reset });
</script>
