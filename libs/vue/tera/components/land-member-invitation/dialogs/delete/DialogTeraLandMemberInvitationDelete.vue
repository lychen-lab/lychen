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
        @click="deleteLandMemberInvitation()"
      >
        {{ tLandMemberInvitation('action.delete.label') }}
      </Button>
    </template>
  </DialogWithCancelButton>
</template>

<script lang="ts" setup>
import Button from '@lychen/vue-components-core/button/Button.vue';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useLandMemberInvitationLabels } from '@lychen/vue-tera/composables/use-land-member-invitation-labels/useLandMemberInvitationLabels';
import { messages, TRANSLATION_KEY } from './i18n';
import { useDeleteLandMemberInvitation } from '@lychen/vue-tera-api/endpoint/land-member-invitation/delete-land-member-invitation';
import { toast } from '@lychen/vue-components-core/toast/use-toast';
import DialogWithCancelButton from '@lychen/vue-components-app/dialogs/with-cancel-button/DialogWithCancelButton.vue';
import type { LandMemberInvitation } from '@lychen/typescript-front-model-business/land/LandMemberInvitation';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

const { t: tLandMemberInvitation } = useLandMemberInvitationLabels();

const { t: t } = useI18nExtended({
  messages,
  rootKey: TRANSLATION_KEY,
  prefixed: true,
});

const { landMemberInvitation } = defineProps<{
  landMemberInvitation: WithRequired<LandMemberInvitation, 'id'>;
}>();

const emit = defineEmits<{ deleted: [] }>();

const { mutateAsync, isPending } = useDeleteLandMemberInvitation();

// Awaited, not given to mutate(): useDeleteLandMemberInvitation refetches the lists, which drops this
// invitation, hence this dialog, and mutate() skips its callbacks once the dialog is gone.
async function deleteLandMemberInvitation() {
  try {
    await mutateAsync(landMemberInvitation.id);
  } catch (error) {
    toast({
      title: tLandMemberInvitation('action.delete.error.message'),
      description: error instanceof Error ? error.message : undefined,
      variant: 'negative',
    });
    return;
  }
  toast({
    title: tLandMemberInvitation('action.delete.success.message'),
    variant: 'positive',
  });
  emit('deleted');
}
</script>
