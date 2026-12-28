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
import type { Variant } from '.';

const { landGreenhouse } = defineProps<{
  landGreenhouse: { name?: string | null };
  variant?: Variant;
}>();
</script>
