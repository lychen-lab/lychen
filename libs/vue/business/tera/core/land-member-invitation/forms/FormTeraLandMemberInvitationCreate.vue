<template>
  <Form
    :form="form"
    class="flex flex-col gap-6"
  >
    <FormFieldEmail :validators="emailValidators" />
    <FormFieldTeraLandRole :land-uuid="landUuid" />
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
import { useLandMemberInvitationLabels } from '../i18n/useLandMemberInvitationLabels';

import { useForm } from '@tanstack/vue-form';

import { useCheckLandMemberInvitationEmail } from '@lychen/vue-business-tera-api/endpoints/land-member-invitation/check-land-member-invitation-email';
import { useCreateLandMemberInvitation } from '@lychen/vue-business-tera-api/endpoints/land-member-invitation/create-land-member-invitation';
import FormFieldTeraLandRole from '../../land-role/forms/fields/FormFieldTeraLandRole.vue';
import type { LandRoleOption } from '../../land-role/forms/fields';
import { extractValuesByKey } from '@lychen/typescript-utils/transformers/extractValuesByKey';

const { t } = useLandMemberInvitationLabels();

const { landUuid } = defineProps<{ landUuid: string }>();

const emit = defineEmits<{ created: [] }>();

interface FormType {
  email: string;
  landRoles: LandRoleOption[];
}

const { mutateAsync: checkEmail } = useCheckLandMemberInvitationEmail();

// Once the address is well formed (FormFieldEmail's own check), the API says whether it is free,
// when the person stops typing.
const emailValidators: FormFieldValidators = {
  onChangeAsyncDebounceMs: 500,
  onChangeAsync: async ({ value: email }: { value: string }) => {
    if (!email) {
      return undefined;
    }
    const { isUnique } = await checkEmail({ email, land: landUuid });
    return isUnique ? undefined : 'This email is already invited';
  },
};

const { mutateAsync, isPending } = useCreateLandMemberInvitation();

// Awaited, not given to mutate(): the dialog may be closed, hence this form gone, before the API
// answers, and mutate() then skips its callbacks, the error's toast among them.
async function createLandMemberInvitation({ email, landRoles }: FormType) {
  try {
    await mutateAsync({
      land: landUuid,
      email,
      landRoles: extractValuesByKey(landRoles, 'uuid'),
    });
  } catch (error) {
    toast({
      title: t('action.create.error.message'),
      description: error instanceof Error ? error.message : undefined,
      variant: 'negative',
    });
    return;
  }
  toast({
    title: t('action.create.success.message'),
    variant: 'positive',
  });
  emit('created');
}

const defaultValues: FormType = { email: '', landRoles: [] };

const form = useForm({
  defaultValues,
  onSubmit: ({ value }) => createLandMemberInvitation(value),
});

const canSubmit = form.useSelector((state) => state.canSubmit);
</script>
