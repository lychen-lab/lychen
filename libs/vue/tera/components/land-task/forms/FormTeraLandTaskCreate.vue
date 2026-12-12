<template>
  <Form
    :form="form"
    class="flex flex-col gap-6"
  >
    <FormFieldTeraLandTaskTitle />
    <Button
      :disabled="!canSubmit || isPending"
      :loading="isPending"
      type="submit"
      class="self-end"
      :label="t('action.create.label')"
    />
  </Form>
</template>

<script lang="ts" setup>
import { toast } from '@lychen/vue-components-core/toast/use-toast';
import Button from '@lychen/vue-components-core/button/Button.vue';
import { Form } from '@lychen/vue-components-core/form';
import { useLandTaskLabels } from '@lychen/vue-tera/composables/use-land-task-labels/useLandTaskLabels';

import { useForm } from '@tanstack/vue-form';

import { useCreateLandTask } from '@lychen/vue-tera-api/endpoint/land-task/create-land-task';
import FormFieldTeraLandTaskTitle from './fields/FormFieldTeraLandTaskTitle.vue';
import type { LandTaskCreateInput } from '@lychen/typescript-front-model-business/land/LandTask';

const { landId } = defineProps<{ landId: string }>();

const emit = defineEmits<{ created: [] }>();

const { t } = useLandTaskLabels();

// The land is the form's own, not a field.
type FormType = Omit<LandTaskCreateInput, 'landId'>;

const { mutateAsync, isPending } = useCreateLandTask();

// Awaited, not given to mutate(): the dialog may be closed, hence this form gone, before the API
// answers, and mutate() then skips its callbacks, the error's toast among them.
async function createLandTask(value: FormType) {
  try {
    await mutateAsync({ ...value, landId });
  } catch (error) {
    toast({
      title: t('action.create.error.message'),
      description: error instanceof Error ? error.message : undefined,
      variant: 'negative',
    });
    return;
  }
  toast({
    title: t('action.create.success.message'),
    variant: 'positive',
  });
  emit('created');
}

const defaultValues: FormType = { title: '' };

const form = useForm({
  defaultValues,
  onSubmit: ({ value }) => createLandTask(value),
});

const canSubmit = form.useSelector((state) => state.canSubmit);
</script>
