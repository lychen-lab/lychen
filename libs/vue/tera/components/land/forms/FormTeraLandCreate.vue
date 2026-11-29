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
import { messages, TRANSLATION_KEY } from '@lychen/i18n-tera/land';

import { useForm } from '@tanstack/vue-form';

import { useMutation } from '@tanstack/vue-query';
import { useTeraApi } from '@lychen/vue-tera-api/client/useTeraApi';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useEventBus } from '@vueuse/core';
import { landPostSucceededEvent } from '@lychen/vue-tera/events/LandEvents';
import FormFieldTeraLandName from './fields/FormFieldTeraLandName.vue';
import FormFieldTeraLandAltitude from './fields/FormFieldTeraLandAltitude.vue';
import FormFieldTeraLandSurface from './fields/FormFieldTeraLandSurface.vue';
import type { ApiLandsPostData } from '@lychen/typescript-tera-api-sdk/generated/tera-api';

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });

type LandPostRequest = ApiLandsPostData['body'];

const { emit } = useEventBus(landPostSucceededEvent);

const { api } = useTeraApi();

const { mutate, isPending } = useMutation({
  mutationFn: async (data: LandPostRequest) => {
    const response = await api.apiLandsPost({ body: data });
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

const defaultValues: LandPostRequest = { name: '', altitude: 0, surface: 1 };

const form = useForm({
  defaultValues,
  onSubmit: ({ value }) => mutate(value),
});

const canSubmit = form.useSelector((state) => state.canSubmit);
</script>
