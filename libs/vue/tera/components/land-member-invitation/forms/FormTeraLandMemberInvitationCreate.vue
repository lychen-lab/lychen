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
import { useLandMemberInvitationLabels } from '@lychen/vue-tera/composables/use-land-member-invitation-labels/useLandMemberInvitationLabels';

import { useForm } from '@tanstack/vue-form';

import { useMutation } from '@tanstack/vue-query';
import { useTeraApi } from '@lychen/vue-tera-api/client/useTeraApi';
import { useEventBus } from '@vueuse/core';
import { landMemberInvitationPostSucceededEvent } from '@lychen/vue-tera/events/LandMemberInvitationEvents';
import FormFieldTeraLandRole from '../../land-role/forms/fields/FormFieldTeraLandRole.vue';
import type { LandRoleOption } from '../../land-role/forms/fields';
import { extractValuesByKey } from '@lychen/typescript-utils/transformers/extractValuesByKey';
import type { ApiLandMemberInvitationsPostData } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { Land } from '@lychen/typescript-front-model-business/land/Land';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

const { t } = useLandMemberInvitationLabels();

const { land } = defineProps<{ land: WithRequired<Land, 'id'> }>();

type FormType = Pick<ApiLandMemberInvitationsPostData['body'], 'email'> & {
  landRoles: LandRoleOption[];
};

// Once the address is well formed (FormFieldEmail's own check), the API says whether it is free,
// when the person stops typing.
const emailValidators: FormFieldValidators = {
  onChangeAsyncDebounceMs: 500,
  onChangeAsync: async ({ value: email }: { value: string }) => {
    if (!land.id) {
      throw new Error('missing.uuid');
    }
    if (!email) {
      return undefined;
    }
    const response = await api.landMemberInvitationCheckEmailUnicity({
      query: { email, land: land.id },
    });
    return response.data?.isUnique ? undefined : 'This email is already invited';
  },
};

const { emit } = useEventBus(landMemberInvitationPostSucceededEvent);

const { api } = useTeraApi();

const { mutate, isPending } = useMutation({
  mutationFn: async (values: FormType) => {
    if (!land.id) {
      throw new Error('missing.uuid');
    }
    const landRoleIds = extractValuesByKey(values.landRoles, 'uuid');
    const response = await api.apiLandMemberInvitationsPost({
      body: {
        email: values.email,
        landRoles: landRoleIds,
        land: land.id,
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
