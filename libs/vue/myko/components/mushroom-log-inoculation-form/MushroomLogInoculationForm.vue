<template>
  <form
    class="flex flex-col gap-4"
    novalidate
    @submit.prevent="onSubmit"
  >
    <InoculationFields :strains="strains" />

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

import type { InoculationInput } from '@lychen/typescript-front-model-business/mushroom/Inoculation';
import type { Strain } from '@lychen/typescript-front-model-business/mushroom/Strain';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import { Button } from '@lychen/vue-components-core/button';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';

import { toFormSchema } from '../form-field/fieldSchemas';
import InoculationFields from './InoculationFields.vue';
import { TRANSLATION_KEY, messages } from './i18n';
import { inoculationFormInitialValues, inoculationFormSchema } from './inoculationFormSchema';

/**
 * The form to inoculate a `prepared` log. It emits the `InoculationInput`; the screen adds the log,
 * owns the request (`submitting`, `errorMessage`) and calls `reset()` once the inoculation is saved.
 */
const props = defineProps<{
  strains: WithRequired<Strain, 'id' | 'name'>[];
  /** A strain already chosen when the form opens, by its id. */
  initialStrainId?: string;
  /** A request is running: the button waits. */
  submitting?: boolean;
  /** What the API answered when it refused, already worded for the person. */
  errorMessage?: string;
}>();

const emit = defineEmits<{ submit: [input: InoculationInput] }>();

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });

const { handleSubmit, resetForm } = useForm({
  validationSchema: toFormSchema(inoculationFormSchema(t)),
  initialValues: inoculationFormInitialValues(props.initialStrainId),
});

const onSubmit = handleSubmit((input) => emit('submit', input));

defineExpose({
  reset: () => resetForm({ values: inoculationFormInitialValues(props.initialStrainId) }),
});
</script>
