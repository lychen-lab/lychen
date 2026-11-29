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
import type { LandRolePermission } from '@lychen/typescript-tera-api-sdk/enums';

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });

const { land } = defineProps<{ land: LandJsonld }>();

type PostInput = ApiLandRolesPostData['body'];
// The generated SDK types `permissions` as a scalar enum union (see FormTeraLandRoleUpdate), but the
// API takes an array of those permission strings, as FormFieldTeraPermissions holds them.
type FormType = Omit<PostInput, 'permissions'> & { permissions: string[] };

const { emit } = useEventBus(landRolePostSucceededEvent);

const { api } = useTeraApi();

const { mutate, isPending } = useMutation({
  mutationFn: async (data: FormType) => {
    if (!land['@id']) {
      throw new Error('missing.@id');
    }
    const response = await api.apiLandRolesPost({
      body: {
        ...data,
        land: land['@id']!,
        // Send the permission list using the generated enum element type (see FormType note above).
        permissions: data.permissions as unknown as LandRolePermission,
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
