<template>
  <div
    class="flex flex-row items-center justify-between gap-4 p-4 active:bg-surface-container-highest"
  >
    <div class="flex flex-col gap-1 overflow-hidden">
      <span class="truncate text-sm font-bold">{{ landTask.title }} </span>
      <span
        v-if="landTask.startDate || landTask.dueDate"
        class="text-xs opacity-70"
      >
        {{
          landTask.startDate && !landTask.dueDate
            ? 'Débute le'
            : !landTask.startDate && landTask.dueDate
              ? 'Dû le'
              : 'Du'
        }}
        <span v-if="landTask.startDate">{{ d(landTask.startDate, 'short') }}</span>
        {{ landTask.startDate && landTask.dueDate ? 'au' : '' }}
        <span
          v-if="landTask.dueDate"
          :class="{ 'text-negative': overdue }"
          >{{ d(landTask.dueDate, 'short') }}</span
        >
      </span>
    </div>
    <div v-if="!noState && landTask.state">
      <BadgeTeraLandTaskState :state="landTask.state" />
    </div>
  </div>
</template>

<script lang="ts" setup>
import { computed } from 'vue';

import { useLandLabels } from '@lychen/vue-tera/composables/use-land-labels/useLandLabels';
import type { Variant } from '.';
import BadgeTeraLandTaskState from '../badges/state/BadgeTeraLandTaskState.vue';
import type { LandTask } from '@lychen/typescript-front-model-business/land/LandTask';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

const { landTask, noState = false } = defineProps<{
  landTask: WithRequired<LandTask, 'title'>;
  noState?: boolean;
  variant?: Variant;
}>();

const { d } = useLandLabels();

const overdue = computed<boolean>(() => {
  if (!landTask.dueDate) return false;
  return landTask.dueDate < new Date();
});
</script>
