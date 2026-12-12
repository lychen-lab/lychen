<template>
  <Dialog v-model:open="open">
    <DialogTrigger as-child>
      <slot />
    </DialogTrigger>
    <DialogContent class="max-h-dvh w-full md:max-w-[50%]">
      <div class="flex flex-col gap-4 overflow-y-auto">
        <DialogHeader class="flex flex-row items-start justify-between gap-10">
          <div class="flex flex-col gap-2 md:w-4/5">
            <DialogTitle>{{ t('title') }}</DialogTitle>
            <DialogDescription>
              {{ t('description') }}
            </DialogDescription>
          </div>
          <DialogClose />
        </DialogHeader>
        <FormTeraLandMemberUpdate
          :land-member="landMember"
          :land="land"
        />
        <Separator class="bg-surface-container-highest" />
        <div class="flex flex-row justify-end gap-2">
          <DialogTeraLandMemberDelete :land-member="landMember">
            <Button
              :label="tLandMember('action.delete.label')"
              variant="negative"
            />
          </DialogTeraLandMemberDelete>
        </div>
      </div>
    </DialogContent>
  </Dialog>
</template>

<script lang="ts" setup>
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
  DialogDescription,
} from '@lychen/vue-components-core/dialog';
import FormTeraLandMemberUpdate from '@lychen/vue-tera/components/land-member/form/FormTeraLandMemberUpdate.vue';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { messages, TRANSLATION_KEY } from './i18n';
import DialogClose from '@lychen/vue-components-core/dialog/DialogClose.vue';
import { useEventBus } from '@vueuse/core';
import {
  landMemberDeleteSucceededEvent,
  landMemberPatchSucceededEvent,
} from '@lychen/vue-tera/events/LandMemberEvents';
import { ref } from 'vue';
import { useLandMemberLabels } from '@lychen/vue-tera/composables/use-land-member-labels/useLandMemberLabels';
import Button from '@lychen/vue-components-core/button/Button.vue';
import { Separator } from '@lychen/vue-components-core/separator';
import DialogTeraLandMemberDelete from '../delete/DialogTeraLandMemberDelete.vue';
import type { LandMemberJsonld } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { Land } from '@lychen/typescript-front-model-business/land/Land';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });
const { t: tLandMember } = useLandMemberLabels();

const { landMember } = defineProps<{
  landMember: LandMemberJsonld;
  land: WithRequired<Land, 'id'>;
}>();

const open = ref(false);

const { on } = useEventBus(landMemberPatchSucceededEvent);
const { on: onDelete } = useEventBus(landMemberDeleteSucceededEvent);

on(() => {
  open.value = false;
});
onDelete(() => {
  open.value = false;
});
</script>
