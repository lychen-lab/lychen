<template>
  <Form
    :form="form"
    class="flex flex-col gap-6"
  >
    <FormFieldTeraLandName />
    <div class="gap-4 md:grid md:grid-cols-2">
      <FormFieldTeraLandSurface />
      <FormFieldTeraLandAltitude />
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
import { useLandLabels } from '@lychen/vue-tera/composables/use-land-labels/useLandLabels';

import { useForm } from '@tanstack/vue-form';

import { useUpdateLand } from '@lychen/vue-tera-api/endpoint/land/update-land';
import type { Land, LandUpdateInput } from '@lychen/typescript-front-model-business/land/Land';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import FormFieldTeraLandName from './fields/FormFieldTeraLandName.vue';
import FormFieldTeraLandAltitude from './fields/FormFieldTeraLandAltitude.vue';
import FormFieldTeraLandSurface from './fields/FormFieldTeraLandSurface.vue';

const { t } = useLandLabels();

const { land } = defineProps<{ land: WithRequired<Land, 'id' | 'name'> }>();

// The land and the lists of lands refetch on their own (useUpdateLand's default onSuccess).
const { mutateAsync, isPending } = useUpdateLand();

// Awaited, not given to mutate(): the user may leave the page, hence this form gone, before the API
// answers, and mutate() then skips its callbacks, the toasts among them.
async function update(input: LandUpdateInput) {
  try {
    await mutateAsync({ id: land.id, input });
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
}

const defaultValues: LandUpdateInput = {
  altitude: land.altitude || 0,
  surface: land.surface || 1,
  name: land.name,
};

const form = useForm({
  defaultValues,
  onSubmit: ({ value }) => update(value),
});

const canSubmit = form.useSelector((state) => state.canSubmit);
// Nothing changed yet: there is nothing to send.
const isDefaultValue = form.useSelector((state) => state.isDefaultValue);
</script>
