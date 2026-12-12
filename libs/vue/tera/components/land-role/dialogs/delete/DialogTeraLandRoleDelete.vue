<template>
  <DialogWithCancelButton
    :title="t('title')"
    :description="t('description')"
  >
    <slot />
    <template #content></template>
    <template #action>
      <Button
        variant="negative"
        :disabled="isPending"
        :loading="isPending"
        @click="deleteLandRole()"
      >
        {{ tLandRole('action.delete.label') }}
      </Button>
    </template>
  </DialogWithCancelButton>
</template>

<script lang="ts" setup>
import Button from '@lychen/vue-components-core/button/Button.vue';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useLandRoleLabels } from '@lychen/vue-tera/composables/use-land-role-labels/useLandRoleLabels';
import { messages, TRANSLATION_KEY } from './i18n';
import { useDeleteLandRole } from '@lychen/vue-tera-api/endpoint/land-role/delete-land-role';
import { toast } from '@lychen/vue-components-core/toast/use-toast';
import DialogWithCancelButton from '@lychen/vue-components-app/dialogs/with-cancel-button/DialogWithCancelButton.vue';
import type { LandRole } from '@lychen/typescript-front-model-business/land/LandRole';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

const { t: tLandRole } = useLandRoleLabels();

const { t: t } = useI18nExtended({
  messages,
  rootKey: TRANSLATION_KEY,
  prefixed: true,
});

const { landRole } = defineProps<{ landRole: WithRequired<LandRole, 'id'> }>();

const emit = defineEmits<{ deleted: [] }>();

const { mutateAsync, isPending } = useDeleteLandRole();

// Awaited, not given to mutate(): useDeleteLandRole refetches the lists, which drops this
// role, hence this dialog, and mutate() skips its callbacks once the dialog is gone.
async function deleteLandRole() {
  try {
    await mutateAsync(landRole.id);
  } catch (error) {
    toast({
      title: tLandRole('action.delete.error.message'),
      description: error instanceof Error ? error.message : undefined,
      variant: 'negative',
    });
    return;
  }
  toast({
    title: tLandRole('action.delete.success.message'),
    variant: 'positive',
  });
  emit('deleted');
}
</script>
