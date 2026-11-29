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
import { messages, TRANSLATION_KEY } from '@lychen/i18n-tera/land';

import { useForm } from '@tanstack/vue-form';

import { useMutation } from '@tanstack/vue-query';
import { useTeraApi } from '@lychen/vue-tera-api/client/useTeraApi';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useEventBus } from '@vueuse/core';
import FormFieldTeraLandName from './fields/FormFieldTeraLandName.vue';
import FormFieldTeraLandAltitude from './fields/FormFieldTeraLandAltitude.vue';
import FormFieldTeraLandSurface from './fields/FormFieldTeraLandSurface.vue';
import { landPatchSucceededEvent } from '@lychen/vue-tera/events/LandEvents';
import type {
  ApiLandsUuidPatchData,
  LandJsonld,
} from '@lychen/typescript-tera-api-sdk/generated/tera-api';

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });

const { land } = defineProps<{ land: LandJsonld }>(); //TODO check if necessary to link to generated code

type LandPatchRequest = ApiLandsUuidPatchData['body'];

const { emit } = useEventBus(landPatchSucceededEvent);

const { api } = useTeraApi();

const { mutate, isPending } = useMutation({
  mutationFn: async (data: LandPatchRequest) => {
    if (!land.uuid) {
      throw new Error('missing.land_uuid');
    }
    const response = await api.apiLandsUuidPatch({
      path: { uuid: land.uuid },
      body: data,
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

const defaultValues: LandPatchRequest = {
  altitude: land.altitude || 0,
  surface: land.surface || 1,
  name: land.name ?? undefined,
};

const form = useForm({
  defaultValues,
  onSubmit: ({ value }) => mutate(value),
});

const canSubmit = form.useSelector((state) => state.canSubmit);
// Nothing changed yet: there is nothing to send.
const isDefaultValue = form.useSelector((state) => state.isDefaultValue);
</script>
