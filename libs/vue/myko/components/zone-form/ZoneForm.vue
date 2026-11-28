<template>
  <form
    class="flex flex-col gap-4"
    novalidate
    @submit.prevent="onSubmit"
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
  </form>
</template>

<script lang="ts" setup>
import { useForm } from 'vee-validate';

import type { Zone, ZoneInput } from '@lychen/typescript-front-model-business/mushroom/Zone';
import { Button } from '@lychen/vue-components-core/button';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';

import { toFormSchema } from '../form-field/fieldSchemas';
import FormFieldText from '../form-field/FormFieldText.vue';
import FormFieldTextarea from '../form-field/FormFieldTextarea.vue';
import { TRANSLATION_KEY, messages } from './i18n';
import { zoneFormSchema } from './zoneFormSchema';

/**
 * The form to create or edit a zone. It emits the `ZoneInput` to send: the screen owns the request
 * (`submitting`, `errorMessage`). To edit, give the zone as `initialValues` and `mode="edit"`.
 */
const props = defineProps<{
  /** `create` unless it says `edit`. */
  mode?: 'create' | 'edit';
  initialValues?: Pick<Zone, 'name' | 'description'>;
  /** A request is running: the button waits. */
  submitting?: boolean;
  /** What the API answered when it refused, already worded for the person. */
  errorMessage?: string;
}>();

const emit = defineEmits<{ submit: [input: ZoneInput] }>();

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });

const { handleSubmit, resetForm } = useForm({
  validationSchema: toFormSchema(zoneFormSchema(t)),
  initialValues: {
    name: props.initialValues?.name ?? '',
    description: props.initialValues?.description ?? '',
  },
});

const onSubmit = handleSubmit((input) => emit('submit', input));

defineExpose({ reset: () => resetForm() });
</script>
