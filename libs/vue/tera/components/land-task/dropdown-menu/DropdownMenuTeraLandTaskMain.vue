<template>
  <DropdownMenu>
    <DropdownMenuTrigger as-child><slot /></DropdownMenuTrigger>
    <DropdownMenuContent class="w-56">
      <DropdownMenuGroup>
        <DropdownMenuItem
          v-if="isSupported"
          @click="copy(landTask.id)"
        >
          <IconHash />
          <span>Copier l'ID</span>
        </DropdownMenuItem>
        <DropdownMenuItem
          v-if="isSupported"
          @click="copy(landTaskURL)"
        >
          <IconClipboardCopy />
          <span>Copier le lien</span>
        </DropdownMenuItem>
      </DropdownMenuGroup>
      <DropdownMenuSeparator />
      <DropdownMenuGroup>
        <DropdownMenuItem>
          <span>Dupliquer</span>
        </DropdownMenuItem>
      </DropdownMenuGroup>
      <DropdownMenuSeparator />
      <DropdownMenuItem
        class="text-negative focus:bg-negative-container focus:text-on-negative-container"
        @click="openDeleteDialog = true"
      >
        {{ tLandTask('action.delete.label') }}
      </DropdownMenuItem>
    </DropdownMenuContent>
  </DropdownMenu>
  <DialogTeraLandTaskDelete
    v-model:open="openDeleteDialog"
    :land-task="landTask"
    @deleted="emit('deleted')"
  />
</template>

<script setup lang="ts">
import type { LandTask } from '@lychen/typescript-front-model-business/land/LandTask';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import { useClipboard } from '@vueuse/core';
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuGroup,
  DropdownMenuItem,
  DropdownMenuSeparator,
  DropdownMenuTrigger,
} from '@lychen/vue-components-core/dropdown-menu';
import { useLandTaskLabels } from '@lychen/vue-tera/composables/use-land-task-labels/useLandTaskLabels';
import { defineAsyncComponent, computed, ref } from 'vue';
import IconHash from '@lychen/vue-icons/IconHash.vue';
import IconClipboardCopy from '@lychen/vue-icons/IconClipboardCopy.vue';
import { useRouter } from 'vue-router';

const DialogTeraLandTaskDelete = defineAsyncComponent(
  () => import('../dialogs/delete/DialogTeraLandTaskDelete.vue'),
);

const router = useRouter();

const landTaskURL = computed(() => {
  return window.location.origin + router.resolve({ query: { taskId: landTask.id } }).href;
});

const { copy, isSupported } = useClipboard();

const { landTask } = defineProps<{ landTask: WithRequired<LandTask, 'id'> }>();

const emit = defineEmits<{ deleted: [] }>();

const { t: tLandTask } = useLandTaskLabels();

const openDeleteDialog = ref(false);
</script>
