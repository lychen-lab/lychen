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
import { useLandRoleLabels } from '@lychen/vue-tera/composables/use-land-role-labels/useLandRoleLabels';

import { useForm } from '@tanstack/vue-form';

import FormFieldTeraLandRoleName from './fields/FormFieldTeraLandRoleName.vue';
import FormFieldTeraPermissions from '../../permission/form/field/FormFieldTeraPermissions.vue';
import { useUpdateLandRole } from '@lychen/vue-tera-api/endpoint/land-role/update-land-role';
import type {
  LandRole,
  LandRoleUpdateInput,
} from '@lychen/typescript-front-model-business/land/LandRole';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

const { t } = useLandRoleLabels();

const { landRole } = defineProps<{
  landRole: WithRequired<LandRole, 'id' | 'permissions' | 'unknownPermissions'>;
}>();

const emit = defineEmits<{ updated: [] }>();

const { mutateAsync, isPending } = useUpdateLandRole();

// Awaited, not given to mutate(): the dialog may be closed, hence this form gone, before the API
// answers, and mutate() then skips its callbacks, the error's toast among them.
async function updateLandRole(input: LandRoleUpdateInput) {
  try {
    await mutateAsync({ id: landRole.id, input });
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

const defaultValues: LandRoleUpdateInput = {
  name: landRole.name,
  permissions: landRole.permissions,
};

const form = useForm({
  defaultValues,
  // The permissions only once changed, and then with those this front does not know yet, which the
  // fields do not show: the list sent replaces the role's.
  onSubmit: ({ value: { name, permissions }, formApi }) =>
    updateLandRole({
      name,
      permissions: formApi.getFieldMeta('permissions')?.isDefaultValue ? undefined : permissions,
      unknownPermissions: landRole.unknownPermissions,
    }),
});

const canSubmit = form.useSelector((state) => state.canSubmit);
// Nothing changed yet: there is nothing to send.
const isDefaultValue = form.useSelector((state) => state.isDefaultValue);
</script>
