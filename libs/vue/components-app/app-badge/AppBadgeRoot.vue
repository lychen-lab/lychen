<template>
  <div :class="cn('app-badge-root flex flex-row items-center justify-start gap-2', props.class)">
    <slot />
  </div>
</template>

<script setup lang="ts">
import { cn } from '@lychen/typescript-utils/tailwind/Cn';
import type { HTMLAttributes } from 'vue';

const props = defineProps<{ class?: HTMLAttributes['class'] }>();
</script>
