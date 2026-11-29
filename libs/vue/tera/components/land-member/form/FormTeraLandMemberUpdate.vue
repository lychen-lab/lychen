<template>
  <Form
    :form="form"
    class="flex flex-col gap-6"
  >
    <FormFieldTeraLandRole :land="land" />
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
import { messages, TRANSLATION_KEY } from '@lychen/i18n-tera/land-member';
import FormFieldTeraLandRole from '../../land-role/forms/fields/FormFieldTeraLandRole.vue';

import { useForm } from '@tanstack/vue-form';

import { useMutation } from '@tanstack/vue-query';
import { useTeraApi } from '@lychen/vue-tera-api/client/useTeraApi';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useEventBus } from '@vueuse/core';

import { landMemberPatchSucceededEvent } from '@lychen/vue-tera/events/LandMemberEvents';
import { extractValuesByKey } from '@lychen/typescript-utils/transformers/extractValuesByKey';
import type {
  LandJsonld,
  LandMemberJsonld,
  LandRoleJsonld,
} from '@lychen/typescript-tera-api-sdk/generated/tera-api';

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });

const { landMember } = defineProps<{
  landMember: Omit<LandMemberJsonld, 'landRoles'> & {
    landRoles?: Pick<LandRoleJsonld, '@id' | 'name'>[];
  };
  land: LandJsonld;
}>();

interface FormType {
  landRoles: Pick<LandRoleJsonld, '@id' | 'name'>[];
}

const { emit } = useEventBus(landMemberPatchSucceededEvent);

const { api } = useTeraApi();

const { mutate, isPending } = useMutation({
  mutationFn: async (values: FormType) => {
    if (!landMember.ulid) {
      throw new Error('missing.ulid');
    }
    const landRoleIds = extractValuesByKey(values.landRoles, '@id');
    const response = await api.apiLandMembersUlidPatch({
      path: { ulid: landMember.ulid },
      body: {
        landRoles: landRoleIds,
      },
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

const defaultValues: FormType = { landRoles: [...(landMember.landRoles ?? [])] };

const form = useForm({
  defaultValues,
  onSubmit: ({ value }) => mutate(value),
});

const canSubmit = form.useSelector((state) => state.canSubmit);
// Nothing changed yet: there is nothing to send.
const isDefaultValue = form.useSelector((state) => state.isDefaultValue);
</script>
