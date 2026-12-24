<template>
  <DialogWithCancelButton
    :title="t(`title`)"
    :description="t(`description`)"
  >
    <slot />
    <template #content></template>
    <template #action>
      <Button
        variant="negative"
        :disabled="isPending"
        :loading="isPending"
        @click="deleteLandTask()"
      >
        {{ tLandTask(`action.delete.label`) }}
      </Button>
    </template>
  </DialogWithCancelButton>
</template>

<script lang="ts" setup>
import Button from '@lychen/vue-components-core/button/Button.vue';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useLandTaskLabels } from '../../../i18n/useLandTaskLabels';
import { messages, TRANSLATION_KEY } from './i18n';
import { useDeleteLandTask } from '@lychen/vue-business-tera-api/endpoints/land-task/delete-land-task';
import { toast } from '@lychen/vue-components-core/toast/use-toast';
import DialogWithCancelButton from '@lychen/vue-components-app/dialogs/with-cancel-button/DialogWithCancelButton.vue';

const { t: tLandTask } = useLandTaskLabels();

const { t: t } = useI18nExtended({
  messages,
  rootKey: TRANSLATION_KEY,
  prefixed: true,
});

const { landTask } = defineProps<{
  landTask: { uuid: string };
}>();

const emit = defineEmits<{ deleted: [] }>();

const { mutateAsync, isPending } = useDeleteLandTask();

// Awaited, not given to mutate(): useDeleteLandTask refetches the lists, which drops this
// task, hence this dialog, and mutate() skips its callbacks once the dialog is gone.
async function deleteLandTask() {
  try {
    await mutateAsync(landTask.uuid);
  } catch (error) {
    toast({
      title: tLandTask('action.delete.error.message'),
      description: error instanceof Error ? error.message : undefined,
      variant: 'negative',
    });
    return;
  }
  toast({
    title: tLandTask('action.delete.success.message'),
    variant: 'positive',
  });
  emit('deleted');
}
</script>
