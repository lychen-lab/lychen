<template>
  <Form
    :form="form"
    class="flex flex-col gap-6"
  >
    <FormFieldTeraLandRoleName />
    <FormFieldTeraPermissions />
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
import { useLandRoleLabels } from '../i18n/useLandRoleLabels';

import { useForm } from '@tanstack/vue-form';

import FormFieldTeraLandRoleName from './fields/FormFieldTeraLandRoleName.vue';
import FormFieldTeraPermissions from '../../permission/forms/fields/FormFieldTeraPermissions.vue';
import {
  LAND_MEMBER_PERMISSION,
  type LandMemberPermission,
} from '../../permission/immutable/landMemberPermission';
import { oneOf } from '@lychen/typescript-utils/transformers/oneOf';
import { useUpdateLandRole } from '@lychen/vue-business-tera-api/endpoints/land-role/update-land-role';

const { t } = useLandRoleLabels();

const { landRole } = defineProps<{
  landRole: {
    uuid: string;
    name?: string | null;
    permissions?: LandMemberPermission[] | null;
  };
}>();

const emit = defineEmits<{ updated: [] }>();

interface FormType {
  name: string;
  permissions: LandMemberPermission[];
}

const { mutateAsync, isPending } = useUpdateLandRole();

// Awaited, not given to mutate(): the dialog may be closed, hence this form gone, before the API
// answers, and mutate() then skips its callbacks, the error's toast among them.
async function updateLandRole(body: Partial<FormType>) {
  try {
    await mutateAsync({ uuid: landRole.uuid, body });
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

function isKnown(permission: LandMemberPermission) {
  return oneOf(LAND_MEMBER_PERMISSION, permission) !== undefined;
}

const rolePermissions = landRole.permissions ?? [];
// Those the API added since, which this front does not know yet: the fields do not show them.
const unknownPermissions = rolePermissions.filter((permission) => !isKnown(permission));

const defaultValues: FormType = {
  name: landRole.name ?? '',
  permissions: rolePermissions.filter(isKnown),
};

const form = useForm({
  defaultValues,
  // The permissions only once changed, and then with the unknown ones: the list sent replaces the
  // role's.
  onSubmit: ({ value: { name, permissions }, formApi }) =>
    updateLandRole({
      name,
      permissions: formApi.getFieldMeta('permissions')?.isDefaultValue
        ? undefined
        : [...permissions, ...unknownPermissions],
    }),
});

const canSubmit = form.useSelector((state) => state.canSubmit);
// Nothing changed yet: there is nothing to send.
const isDefaultValue = form.useSelector((state) => state.isDefaultValue);
</script>
