<template>
  <Form
    :form="form"
    class="flex flex-col gap-6"
  >
    <FormFieldTeraLandRoleName />
    <FormFieldTeraPermissions />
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
import { messages, TRANSLATION_KEY } from '@lychen/i18n-tera/land-role';

import { useForm } from '@tanstack/vue-form';

import { useMutation } from '@tanstack/vue-query';
import { useTeraApi } from '@lychen/vue-tera-api/client/useTeraApi';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useEventBus } from '@vueuse/core';
import { landRolePostSucceededEvent } from '@lychen/vue-tera/events/LandRoleEvents';
import FormFieldTeraLandRoleName from './fields/FormFieldTeraLandRoleName.vue';
import FormFieldTeraPermissions from '../../permission/form/field/FormFieldTeraPermissions.vue';
import type {
  ApiLandRolesPostData,
  LandJsonld,
} from '@lychen/typescript-tera-api-sdk/generated/tera-api';

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });

const { land } = defineProps<{ land: LandJsonld }>();

type PostInput = ApiLandRolesPostData['body'];
// The land is the form's own, not a field.
type FormType = Omit<PostInput, 'land' | 'permissions'> & {
  permissions: NonNullable<PostInput['permissions']>;
};

const { emit } = useEventBus(landRolePostSucceededEvent);

const { api } = useTeraApi();

const { mutate, isPending } = useMutation({
  mutationFn: async (data: FormType) => {
    if (!land.uuid) {
      throw new Error('missing.uuid');
    }
    const response = await api.apiLandRolesPost({
      body: {
        ...data,
        land: land.uuid,
      },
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

const defaultValues: FormType = { name: '', permissions: [] };

const form = useForm({
  defaultValues,
  onSubmit: ({ value }) => mutate(value),
});

const canSubmit = form.useSelector((state) => state.canSubmit);
</script>
