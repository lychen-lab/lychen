<template>
  <Form
    :form="form"
    class="flex flex-col gap-4"
  >
    <FormFieldText
      name="name"
      :label="t('name_label')"
    />
    <FormFieldTextarea
      name="description"
      :label="t('description_label')"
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
import type * as z from 'zod';

import { Button } from '@lychen/vue-components-core/button';
import { Form } from '@lychen/vue-components-core/form';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';

import type { FormValues } from '../../common/forms/fields/fieldSchemas';
import FormFieldText from '../../common/forms/fields/FormFieldText.vue';
import FormFieldTextarea from '../../common/forms/fields/FormFieldTextarea.vue';
import { TRANSLATION_KEY, messages } from './i18n';
import { zoneFormSchema } from './zoneFormSchema';

/**
 * The form to create or edit a zone. It emits the zone (`zoneFormSchema`): the screen owns the request
 * (`submitting`, `errorMessage`). To edit, give the zone as `initialValues` and `mode="edit"`.
 */
const props = defineProps<{
  /** `create` unless it says `edit`. */
  mode?: 'create' | 'edit';
  initialValues?: { name?: string | null; description?: string | null };
  /** A request is running: the button waits. */
  submitting?: boolean;
  /** What the API answered when it refused, already worded for the person. */
  errorMessage?: string;
}>();

const emit = defineEmits<{ submit: [input: z.output<ReturnType<typeof zoneFormSchema>>] }>();

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });

const schema = zoneFormSchema(t);

const defaultValues: FormValues<typeof schema> = {
  name: props.initialValues?.name ?? '',
  description: props.initialValues?.description ?? '',
};

const form = useForm({
  defaultValues,
  validators: { onChange: schema },
  onSubmit: ({ value }) => emit('submit', schema.parse(value)),
});

defineExpose({ reset: () => form.reset() });
</script>
