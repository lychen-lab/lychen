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
import { messages, TRANSLATION_KEY } from '@lychen/i18n-tera/land-member-invitation';

import { useForm } from '@tanstack/vue-form';

import { useMutation } from '@tanstack/vue-query';
import { useTeraApi } from '@lychen/vue-tera-api/client/useTeraApi';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useEventBus } from '@vueuse/core';
import FormFieldTeraLandRole from '../../land-role/forms/fields/FormFieldTeraLandRole.vue';
import { toLandRoleOptions, type LandRoleOption } from '../../land-role/forms/fields';

import { landMemberInvitationPatchSucceededEvent } from '@lychen/vue-tera/events/LandMemberInvitationEvents';
import { extractValuesByKey } from '@lychen/typescript-utils/transformers/extractValuesByKey';
import type {
  LandJsonld,
  LandMemberInvitationJsonld,
} from '@lychen/typescript-tera-api-sdk/generated/tera-api';

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });

const { landMemberInvitation } = defineProps<{
  landMemberInvitation: Pick<LandMemberInvitationJsonld, 'uuid' | 'landRoles' | 'landRoleNames'>;
  land: LandJsonld;
}>();

type FormType = { landRoles: LandRoleOption[] };

const { emit } = useEventBus(landMemberInvitationPatchSucceededEvent);

const { api } = useTeraApi();

const { mutate, isPending } = useMutation({
  mutationFn: async (data: FormType) => {
    if (!landMemberInvitation.uuid) {
      throw new Error('missing.uuid');
    }
    let landRoleIds;
    if (data.landRoles) {
      landRoleIds = extractValuesByKey(data.landRoles, 'uuid');
    }
    const response = await api.apiLandMemberInvitationsUuidPatch({
      path: { uuid: landMemberInvitation.uuid },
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

const defaultValues: FormType = {
  landRoles: toLandRoleOptions(landMemberInvitation.landRoles, landMemberInvitation.landRoleNames),
};

const form = useForm({
  defaultValues,
  onSubmit: ({ value }) => mutate(value),
});

const canSubmit = form.useSelector((state) => state.canSubmit);
// Nothing changed yet: there is nothing to send.
const isDefaultValue = form.useSelector((state) => state.isDefaultValue);
</script>
