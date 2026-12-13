<template>
  <div
    class="text-on-surface-container flex h-full flex-row items-center justify-between gap-4 rounded-3xl bg-surface-container-high p-4 active:bg-surface-container-highest"
  >
    <div class="flex flex-col gap-1">
      <span class="truncate text-sm">{{ landGreenhouse.name }} </span>
    </div>
  </div>
</template>

<script lang="ts" setup>
import type { LandGreenhouse } from '@lychen/typescript-front-model-business/land/LandGreenhouse';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import type { Variant } from '.';

const { landGreenhouse } = defineProps<{
  landGreenhouse: WithRequired<LandGreenhouse, 'name'>;
  variant?: Variant;
}>();
</script>
