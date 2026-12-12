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

import { useMutation } from '@tanstack/vue-query';
import { useTeraApi } from '@lychen/vue-tera-api/client/useTeraApi';
import { useEventBus } from '@vueuse/core';
import FormFieldTeraLandTaskTitle from './fields/FormFieldTeraLandTaskTitle.vue';
import type { ApiLandTasksPostData } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { Land } from '@lychen/typescript-front-model-business/land/Land';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import { EVENT_landTaskPostSucceeded } from '@lychen/vue-tera/events/LandTaskEvents';

const { land } = defineProps<{ land: WithRequired<Land, 'id'> }>();

const { t } = useLandTaskLabels();

// The land is the form's own, not a field.
type FormType = Omit<ApiLandTasksPostData['body'], 'land'>;

const { emit } = useEventBus(EVENT_landTaskPostSucceeded);

const { api } = useTeraApi();

const { mutate, isPending } = useMutation({
  mutationFn: async (data: FormType) => {
    if (!land.id) {
      throw new Error('missing.uuid');
    }
    const response = await api.apiLandTasksPost({
      body: { ...data, land: land.id },
    });
    return response.data;
  },
  onSuccess: (data, variables, context) => {
    toast({
      title: t('action.create.success.message'),
      variant: 'positive',
    });
    emit(data);
  },
  onError: (error, variables, context) => {
    toast({
      title: t('action.create.error.message'),
      description: error.message,
      variant: 'negative',
    });
  },
});

const defaultValues: FormType = { title: '' };

const form = useForm({
  defaultValues,
  onSubmit: ({ value }) => mutate(value),
});

const canSubmit = form.useSelector((state) => state.canSubmit);
</script>
