<template>
  <Form
    :form="form"
    class="flex flex-col gap-6"
  >
    <FormFieldEmail :validators="emailValidators" />
    <FormFieldTeraLandRole :land="land" />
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
import { Form, type FormFieldValidators } from '@lychen/vue-components-core/form';
import FormFieldEmail from '@lychen/vue-components-app/fields/email/FormFieldEmail.vue';
import { messages, TRANSLATION_KEY } from '@lychen/i18n-tera/land-member-invitation';

import { useForm } from '@tanstack/vue-form';

import { useMutation } from '@tanstack/vue-query';
import { useTeraApi } from '@lychen/vue-tera-api/client/useTeraApi';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useEventBus } from '@vueuse/core';
import { landMemberInvitationPostSucceededEvent } from '@lychen/vue-tera/events/LandMemberInvitationEvents';
import FormFieldTeraLandRole from '../../land-role/forms/fields/FormFieldTeraLandRole.vue';
import type { LandRoleOption } from '../../land-role/forms/fields';
import { extractValuesByKey } from '@lychen/typescript-utils/transformers/extractValuesByKey';
import type {
  ApiLandMemberInvitationsPostData,
  LandJsonld,
} from '@lychen/typescript-tera-api-sdk/generated/tera-api';

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });

const { land } = defineProps<{ land: LandJsonld }>();

type FormType = Pick<ApiLandMemberInvitationsPostData['body'], 'email'> & {
  landRoles: LandRoleOption[];
};

// Once the address is well formed (FormFieldEmail's own check), the API says whether it is free,
// when the person stops typing.
const emailValidators: FormFieldValidators = {
  onChangeAsyncDebounceMs: 500,
  onChangeAsync: async ({ value: email }: { value: string }) => {
    if (!land.uuid) {
      throw new Error('missing.uuid');
    }
    if (!email) {
      return undefined;
    }
    const response = await api.landMemberInvitationCheckEmailUnicity({
      query: { email, land: land.uuid },
    });
    return response.data?.isUnique ? undefined : 'This email is already invited';
  },
};

const { emit } = useEventBus(landMemberInvitationPostSucceededEvent);

const { api } = useTeraApi();

const { mutate, isPending } = useMutation({
  mutationFn: async (values: FormType) => {
    if (!land.uuid) {
      throw new Error('missing.uuid');
    }
    const landRoleIds = extractValuesByKey(values.landRoles, 'uuid');
    const response = await api.apiLandMemberInvitationsPost({
      body: {
        email: values.email,
        landRoles: landRoleIds,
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

const defaultValues: FormType = { email: '', landRoles: [] };

const form = useForm({
  defaultValues,
  onSubmit: ({ value }) => mutate(value),
});

const canSubmit = form.useSelector((state) => state.canSubmit);
</script>
