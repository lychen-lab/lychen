<template>
  <Dialog @update:open="deletion.reset()">
    <DialogTrigger as-child>
      <Button
        variant="ghost"
        size="sm"
        :label="t('delete')"
      />
    </DialogTrigger>
    <DialogContent>
      <DialogHeader>
        <DialogTitle>{{ t('title_delete', { label: log.label }) }}</DialogTitle>
        <DialogDescription>{{ t('description_delete') }}</DialogDescription>
      </DialogHeader>
      <p
        v-if="errorMessage"
        role="alert"
        class="text-sm text-negative"
      >
        {{ errorMessage }}
      </p>
      <DialogFooter class="flex-row justify-end gap-3">
        <DialogClose as-child>
          <Button
            variant="ghost"
            :label="t('cancel')"
          />
        </DialogClose>
        <Button
          variant="negative"
          :label="t('confirm_delete')"
          :loading="deletion.isPending.value"
          @click="deletion.mutate(log.id, { onSuccess: () => emit('deleted') })"
        />
      </DialogFooter>
    </DialogContent>
  </Dialog>
</template>

<script lang="ts" setup>
import { computed } from 'vue';

import type { MushroomLog } from '@lychen/typescript-front-model-business/mushroom/MushroomLog';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import { Button } from '@lychen/vue-components-core/button';
import {
  Dialog,
  DialogClose,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
} from '@lychen/vue-components-core/dialog';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useDeleteMushroomLog } from '@lychen/vue-myko-api/endpoint/mushroom-log/delete-mushroom-log';

import { readApiStatus } from '@/api/readApiStatus';

import { MESSAGES, TRANSLATION_KEY } from './i18n';

defineProps<{ log: WithRequired<MushroomLog, 'id' | 'label'> }>();

const emit = defineEmits<{ deleted: [] }>();

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

const deletion = useDeleteMushroomLog();

// Should the API refuse to delete a log (409 or 422, for data tied to it), the dialog stays open
// and says why; any other failure is worth another try.
const errorMessage = computed(() => {
  if (!deletion.error.value) {
    return undefined;
  }
  const status = readApiStatus(deletion.error.value);
  return status === 409 || status === 422 ? t('delete_refused') : t('delete_error');
});
</script>
