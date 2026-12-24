<template>
  <Form
    :form="form"
    class="flex flex-col gap-6"
  >
    <FormFieldTeraLandRole :land-uuid="landUuid" />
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
import { useLandMemberInvitationLabels } from '../i18n/useLandMemberInvitationLabels';

import { useForm } from '@tanstack/vue-form';

import { useUpdateLandMemberInvitation } from '@lychen/vue-business-tera-api/endpoints/land-member-invitation/update-land-member-invitation';
import FormFieldTeraLandRole from '../../land-role/forms/fields/FormFieldTeraLandRole.vue';
import { toSelectedLandRoleOptions, type LandRoleOption } from '../../land-role/forms/fields';
import { extractValuesByKey } from '@lychen/typescript-utils/transformers/extractValuesByKey';

const { t } = useLandMemberInvitationLabels();

const { landMemberInvitation } = defineProps<{
  landMemberInvitation: {
    uuid: string;
    /** The uuids of its roles and, in the same order, their names. */
    landRoles?: string[] | null;
    landRoleNames?: string[] | null;
  };
  landUuid: string;
}>();

const emit = defineEmits<{ updated: [] }>();

type FormType = { landRoles: LandRoleOption[] };

const { mutateAsync, isPending } = useUpdateLandMemberInvitation();

// Awaited, not given to mutate(): the dialog may be closed, hence this form gone, before the API
// answers, and mutate() then skips its callbacks, the error's toast among them.
async function updateLandMemberInvitation({ landRoles }: FormType) {
  try {
    await mutateAsync({
      uuid: landMemberInvitation.uuid,
      body: { landRoles: extractValuesByKey(landRoles, 'uuid') },
    });
  } catch (error) {
    toast({
      title: t('action.update.error.message'),
      description: error instanceof Error ? error.message : undefined,
      variant: 'negative',
    });
    return;
  }
  toast({
    title: t('action.update.success.message'),
    variant: 'positive',
  });
  emit('updated');
}

const defaultValues: FormType = {
  landRoles: toSelectedLandRoleOptions(landMemberInvitation),
};

const form = useForm({
  defaultValues,
  onSubmit: ({ value }) => updateLandMemberInvitation(value),
});

const canSubmit = form.useSelector((state) => state.canSubmit);
// Nothing changed yet: there is nothing to send.
const isDefaultValue = form.useSelector((state) => state.isDefaultValue);
</script>
