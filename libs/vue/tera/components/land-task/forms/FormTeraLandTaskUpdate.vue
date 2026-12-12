<template>
  <Form
    :form="form"
    class="flex flex-col gap-6"
  >
    <FormFieldTeraLandTaskTitle />
    <div class="grid grid-cols-2">
      <ul>
        <li>Status</li>
        <li>Date de début</li>
        <li>Date de fin</li>
      </ul>
    </div>
    <div>Content</div>
    <div>
      <BaseHeading variant="h3">Land Area</BaseHeading>
    </div>
    <Button
      :disabled="!canSubmit || isPending || isDefaultValue"
      :loading="isPending"
      size="sm"
      type="submit"
      class="self-end"
      :label="t('action.update.label')"
    />
  </Form>
</template>

<script lang="ts" setup>
import { toast } from '@lychen/vue-components-core/toast/use-toast';
import Button from '@lychen/vue-components-core/button/Button.vue';
import { Form } from '@lychen/vue-components-core/form';
import BaseHeading from '@lychen/vue-components-app/base-heading/BaseHeading.vue';
import { useLandTaskLabels } from '@lychen/vue-tera/composables/use-land-task-labels/useLandTaskLabels';

import { useForm } from '@tanstack/vue-form';

import { useUpdateLandTask } from '@lychen/vue-tera-api/endpoint/land-task/update-land-task';
import FormFieldTeraLandTaskTitle from './fields/FormFieldTeraLandTaskTitle.vue';
import type { LandTask } from '@lychen/typescript-front-model-business/land/LandTask';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

const { t } = useLandTaskLabels();

const { landTask } = defineProps<{
  landTask: WithRequired<LandTask, 'id'>;
}>();

const emit = defineEmits<{ updated: [] }>();

interface FormType {
  title: NonNullable<LandTask['title']>;
}

const { mutateAsync, isPending } = useUpdateLandTask();

// Awaited, not given to mutate(): the dialog may be closed, hence this form gone, before the API
// answers, and mutate() then skips its callbacks, the error's toast among them.
async function updateLandTask(input: FormType) {
  try {
    await mutateAsync({ id: landTask.id, input });
  } catch (error) {
    toast({
      title: t('action.update.error.message'),
      description: error instanceof Error ? error.message : undefined,
      variant: 'negative',
    });
    return;
  }
  toast({
    title: t('action.update.success.message'),
    variant: 'positive',
  });
  emit('updated');
}

const defaultValues: FormType = { title: landTask.title || '' };

const form = useForm({
  defaultValues,
  onSubmit: ({ value }) => updateLandTask(value),
});

const canSubmit = form.useSelector((state) => state.canSubmit);
// Nothing changed yet: there is nothing to send.
const isDefaultValue = form.useSelector((state) => state.isDefaultValue);
</script>
