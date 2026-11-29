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
import { messages, TRANSLATION_KEY } from '@lychen/i18n-tera/land-task';

import { useForm } from '@tanstack/vue-form';

import { useMutation } from '@tanstack/vue-query';
import { useTeraApi } from '@lychen/vue-tera-api/client/useTeraApi';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useEventBus } from '@vueuse/core';

import { EVENT_landTaskPatchSucceeded } from '@lychen/vue-tera/events/LandTaskEvents';
import FormFieldTeraLandTaskTitle from './fields/FormFieldTeraLandTaskTitle.vue';
import type { LandTaskJsonld } from '@lychen/typescript-tera-api-sdk/generated/tera-api';

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });

const { landTask } = defineProps<{
  landTask: LandTaskJsonld;
}>();

interface FormType {
  title: NonNullable<LandTaskJsonld['title']>;
}

const { emit } = useEventBus(EVENT_landTaskPatchSucceeded);

const { api } = useTeraApi();

const { mutate, isPending } = useMutation({
  mutationFn: async (values: FormType) => {
    if (!landTask.uuid) {
      throw new Error('missing.uuid');
    }
    const response = await api.apiLandTasksUuidPatch({
      path: { uuid: landTask.uuid },
      body: values,
    });
    return response.data;
  },
  onSuccess: (data, variables, context) => {
    toast({
      title: t('action.update.success.message'),
      variant: 'positive',
    });
    emit(data);
  },
  onError: (error, variables, context) => {
    toast({
      title: t('action.update.error.message'),
      description: error.message,
      variant: 'negative',
    });
  },
});

const defaultValues: FormType = { title: landTask.title || '' };

const form = useForm({
  defaultValues,
  onSubmit: ({ value }) => mutate(value),
});

const canSubmit = form.useSelector((state) => state.canSubmit);
// Nothing changed yet: there is nothing to send.
const isDefaultValue = form.useSelector((state) => state.isDefaultValue);
</script>
