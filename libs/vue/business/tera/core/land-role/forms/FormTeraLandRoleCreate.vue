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
import { useLandRoleLabels } from '../i18n/useLandRoleLabels';

import { useForm } from '@tanstack/vue-form';

import FormFieldTeraLandRoleName from './fields/FormFieldTeraLandRoleName.vue';
import FormFieldTeraPermissions from '../../permission/forms/fields/FormFieldTeraPermissions.vue';
import type { LandMemberPermission } from '../../permission/immutable/landMemberPermission';
import { useCreateLandRole } from '@lychen/vue-business-tera-api/endpoints/land-role/create-land-role';

const { t } = useLandRoleLabels();

const { landUuid } = defineProps<{ landUuid: string }>();

const emit = defineEmits<{ created: [] }>();

// The land is the form's own, not a field.
interface FormType {
  name: string;
  permissions: LandMemberPermission[];
}

const { mutateAsync, isPending } = useCreateLandRole();

// Awaited, not given to mutate(): the dialog may be closed, hence this form gone, before the API
// answers, and mutate() then skips its callbacks, the error's toast among them.
async function createLandRole(value: FormType) {
  try {
    await mutateAsync({ ...value, land: landUuid });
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

const defaultValues: FormType = { name: '', permissions: [] };

const form = useForm({
  defaultValues,
  onSubmit: ({ value }) => createLandRole(value),
});

const canSubmit = form.useSelector((state) => state.canSubmit);
</script>
