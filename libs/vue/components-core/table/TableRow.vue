<template>
  <tr
    :class="
      cn(
        'border-b border-on-surface/15 transition-colors hover:bg-on-surface/10 data-[state=selected]:border-primary-container/80 data-[state=selected]:bg-primary-container/50',
        props.class,
      )
    "
  >
    <slot />
  </tr>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';
import { cn } from '@lychen/typescript-utils/tailwind/Cn';

const props = defineProps<{
  class?: HTMLAttributes['class'];
}>();
</script>
