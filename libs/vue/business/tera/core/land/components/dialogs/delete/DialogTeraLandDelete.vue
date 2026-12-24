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
        @click="deleteLand()"
      >
        {{ tLand('action.delete.label') }}
      </Button>
    </template>
  </DialogWithCancelButton>
</template>

<script lang="ts" setup>
import Button from '@lychen/vue-components-core/button/Button.vue';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useLandLabels } from '../../../i18n/useLandLabels';
import { messages, TRANSLATION_KEY } from './i18n';
import { useDeleteLand } from '@lychen/vue-business-tera-api/endpoints/land/delete-land';
import { toast } from '@lychen/vue-components-core/toast/use-toast';
import DialogWithCancelButton from '@lychen/vue-components-app/dialogs/with-cancel-button/DialogWithCancelButton.vue';

const { t: tLand } = useLandLabels();

const { t: t } = useI18nExtended({
  messages,
  rootKey: TRANSLATION_KEY,
  prefixed: true,
});

const { land } = defineProps<{ land: { uuid: string } }>();

const emit = defineEmits<{ deleted: [] }>();

// The land leaves the cache and the lists of lands refetch on their own (useDeleteLand's
// default onSuccess).
const { mutateAsync, isPending } = useDeleteLand();

// Awaited, not given to mutate(): the user may leave the page, hence this dialog gone, before the
// API answers, and mutate() then skips its callbacks, the toasts among them.
async function deleteLand() {
  try {
    await mutateAsync(land.uuid);
  } catch (error) {
    toast({
      title: tLand('action.delete.error.message'),
      description: error instanceof Error ? error.message : undefined,
      variant: 'negative',
    });
    return;
  }
  toast({
    title: tLand('action.delete.success.message'),
    variant: 'positive',
  });
  emit('deleted');
}
</script>
