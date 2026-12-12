<template>
  <DialogWithCancelButton
    :title="t(`${leave ? 'leave.' : ''}title`)"
    :description="t(`${leave ? 'leave.' : ''}description`)"
  >
    <slot />
    <template #content></template>
    <template #action>
      <Button
        variant="negative"
        :disabled="isPending"
        :loading="isPending"
        @click="deleteLandMember()"
      >
        {{ tLandMember(`action.${leave ? 'leave' : 'delete'}.label`) }}
      </Button>
    </template>
  </DialogWithCancelButton>
</template>

<script lang="ts" setup>
import Button from '@lychen/vue-components-core/button/Button.vue';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useLandMemberLabels } from '@lychen/vue-tera/composables/use-land-member-labels/useLandMemberLabels';
import { messages, TRANSLATION_KEY } from './i18n';
import { useDeleteLandMember } from '@lychen/vue-tera-api/endpoint/land-member/delete-land-member';
import { toast } from '@lychen/vue-components-core/toast/use-toast';
import DialogWithCancelButton from '@lychen/vue-components-app/dialogs/with-cancel-button/DialogWithCancelButton.vue';
import type { LandMember } from '@lychen/typescript-front-model-business/land/LandMember';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

const { t: tLandMember } = useLandMemberLabels();

const { t: t } = useI18nExtended({
  messages,
  rootKey: TRANSLATION_KEY,
  prefixed: true,
});

const { landMember, leave = false } = defineProps<{
  landMember: WithRequired<LandMember, 'id'>;
  leave?: boolean;
}>();

const emit = defineEmits<{ deleted: [] }>();

const { mutateAsync, isPending } = useDeleteLandMember();

// Awaited, not given to mutate(): useDeleteLandMember refetches the lists, which drops this
// member, hence this dialog, and mutate() skips its callbacks once the dialog is gone.
async function deleteLandMember() {
  try {
    await mutateAsync(landMember.id);
  } catch (error) {
    toast({
      title: tLandMember('action.delete.error.message'),
      description: error instanceof Error ? error.message : undefined,
      variant: 'negative',
    });
    return;
  }
  toast({
    title: tLandMember('action.delete.success.message'),
    variant: 'positive',
  });
  emit('deleted');
}
</script>
