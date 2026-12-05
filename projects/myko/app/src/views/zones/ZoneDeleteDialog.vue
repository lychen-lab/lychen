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
        <DialogTitle>{{ t('title_delete', { name: zone.name }) }}</DialogTitle>
        <DialogDescription>{{ t('description') }}</DialogDescription>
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
          :label="t('confirm')"
          :loading="deletion.isPending.value"
          @click="deletion.mutate(zone.id)"
        />
      </DialogFooter>
    </DialogContent>
  </Dialog>
</template>

<script lang="ts" setup>
import { computed } from 'vue';

import { readApiStatus } from '@lychen/typescript-api-client/readApiStatus';
import type { Zone } from '@lychen/typescript-front-model-business/mushroom/Zone';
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
import { useDeleteZone } from '@lychen/vue-myko-api/endpoint/zone/delete-zone';

import { MESSAGES, TRANSLATION_KEY } from './i18n';

defineProps<{ zone: WithRequired<Zone, 'id' | 'name'> }>();

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

// Once the zone is gone, the list refetches and this row, with its dialog, goes away.
const deletion = useDeleteZone();

// The API refuses (409) to delete a zone that still holds logs: the dialog stays open and says why.
const errorMessage = computed(() => {
  if (!deletion.error.value) {
    return undefined;
  }
  return readApiStatus(deletion.error.value) === 409 ? t('has_logs') : t('error');
});
</script>
