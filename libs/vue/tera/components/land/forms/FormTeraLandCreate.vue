<template>
  <Form
    :form="form"
    class="flex flex-col gap-6"
  >
    <FormFieldTeraLandName />
    <FormFieldTeraLandSurface />
    <FormFieldTeraLandAltitude />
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
import { useLandLabels } from '@lychen/vue-tera/composables/use-land-labels/useLandLabels';

import { useForm } from '@tanstack/vue-form';

import { useCreateLand } from '@lychen/vue-tera-api/endpoint/land/create-land';
import type { Land, LandCreateInput } from '@lychen/typescript-front-model-business/land/Land';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import FormFieldTeraLandName from './fields/FormFieldTeraLandName.vue';
import FormFieldTeraLandAltitude from './fields/FormFieldTeraLandAltitude.vue';
import FormFieldTeraLandSurface from './fields/FormFieldTeraLandSurface.vue';

const { t } = useLandLabels();

const emit = defineEmits<{ created: [land: WithRequired<Land, 'id'>] }>();

// The lists of lands refetch on their own (useCreateLand's default onSuccess).
const { mutateAsync, isPending } = useCreateLand();

// Awaited, not given to mutate(): the dialog may be closed, hence this form gone, before the API
// answers, and mutate() then skips its callbacks, the toasts among them.
async function create(input: LandCreateInput) {
  let land: WithRequired<Land, 'id'>;
  try {
    land = await mutateAsync(input);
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
  emit('created', land);
}

const defaultValues: LandCreateInput = { name: '', altitude: 0, surface: 1 };

const form = useForm({
  defaultValues,
  onSubmit: ({ value }) => create(value),
});

const canSubmit = form.useSelector((state) => state.canSubmit);
</script>
