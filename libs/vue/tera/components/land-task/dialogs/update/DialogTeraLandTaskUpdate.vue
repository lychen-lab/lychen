<template>
  <Dialog v-model:open="open">
    <DialogTrigger as-child>
      <slot />
    </DialogTrigger>
    <DialogContent
      :id="`dialog-content-${landTask.id}`"
      class="max-h-dvh w-full md:max-w-[70%]"
    >
      <div class="flex flex-col gap-4 overflow-y-auto">
        <DialogHeader
          v-if="landTask"
          class="flex flex-row items-center justify-between gap-10 border-b border-on-surface/20 py-2"
        >
          <div class="flew-row flex items-center gap-4">
            <p>
              <span
                v-if="land"
                class="font-bold"
                >{{ land.name }}</span
              >
              / Tâches
            </p>
            <Badge
              variant="outline"
              class="text-on-surface/60"
              >{{ landTask.id }}</Badge
            >
          </div>
          <div class="flew-row flex items-center gap-4">
            <DropdownMenuTeraLandTaskMain
              :land-task="landTask"
              @deleted="open = false"
            >
              <Button
                size="sm"
                variant="ghost"
              >
                <template #icon><IconEllipsisVertical /></template>
              </Button>
            </DropdownMenuTeraLandTaskMain>

            <DialogClose
              as-child
              @click="onClose()"
            />
          </div>
        </DialogHeader>
        <div v-if="landTask"></div>
        <p v-if="landTask.createdAt">{{ d(landTask.createdAt, 'long') }}</p>
        <FormTeraLandTaskUpdate
          :land-task="landTask"
          @updated="open = false"
        />
      </div>
    </DialogContent>
  </Dialog>
</template>

<script lang="ts" setup>
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogClose,
  DialogTrigger,
} from '@lychen/vue-components-core/dialog';
import IconEllipsisVertical from '@lychen/vue-icons/IconEllipsisVertical.vue';
import { Badge } from '@lychen/vue-components-core/badge';
import FormTeraLandTaskUpdate from '@lychen/vue-tera/components/land-task/forms/FormTeraLandTaskUpdate.vue';
import { inject, watch } from 'vue';
import { useLandTaskLabels } from '@lychen/vue-tera/composables/use-land-task-labels/useLandTaskLabels';
import Button from '@lychen/vue-components-core/button/Button.vue';
import type { LandTask } from '@lychen/typescript-front-model-business/land/LandTask';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import DropdownMenuTeraLandTaskMain from '../../dropdown-menu/DropdownMenuTeraLandTaskMain.vue';
import { useRouter } from 'vue-router';
import { INJECTKEY_DIALOG_LAND_TASK_UPDATE_LAND } from '.';

const { d } = useLandTaskLabels();

const { landTask } = defineProps<{
  landTask: WithRequired<LandTask, 'id'>;
}>();

const open = defineModel<boolean>('open');

const land = inject(INJECTKEY_DIALOG_LAND_TASK_UPDATE_LAND);

const router = useRouter();

watch(
  open,
  (newValue) => {
    if (newValue) {
      router.push({ query: { taskId: landTask.id } });
    }
  },
  { immediate: true },
);

function onClose() {
  router.push({ query: {} });
  open.value = false;
}
</script>
