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
        <FormTeraLandRoleUpdate
          :land-role="landRole"
          @updated="open = false"
        />
        <Separator class="bg-surface-container-highest" />
        <div class="flex flex-row justify-end gap-2">
          <DialogTeraLandRoleDelete
            :land-role="landRole"
            @deleted="open = false"
          >
            <Button
              :label="tLandRole('action.delete.label')"
              variant="negative"
            />
          </DialogTeraLandRoleDelete>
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
import FormTeraLandRoleUpdate from '../../../forms/FormTeraLandRoleUpdate.vue';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { messages, TRANSLATION_KEY } from './i18n';
import DialogClose from '@lychen/vue-components-core/dialog/DialogClose.vue';
import { ref } from 'vue';
import { useLandRoleLabels } from '../../../i18n/useLandRoleLabels';
import Button from '@lychen/vue-components-core/button/Button.vue';
import { Separator } from '@lychen/vue-components-core/separator';
import type { LandMemberPermission } from '../../../../permission/immutable/landMemberPermission';
import DialogTeraLandRoleDelete from '../delete/DialogTeraLandRoleDelete.vue';

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });
const { t: tLandRole } = useLandRoleLabels();

const { landRole } = defineProps<{
  landRole: {
    uuid: string;
    name?: string | null;
    permissions?: LandMemberPermission[] | null;
  };
}>();

const open = ref(false);
</script>
