<template>
  <span
    :class="
      cn('font-lexend text-lg leading-none font-black tracking-wide antialiased', props.class)
    "
  >
    {{ value }}
  </span>
</template>

<script setup lang="ts">
import { cn } from '@lychen/typescript-utils/tailwind/Cn';
import { type HTMLAttributes } from 'vue';

const props = defineProps<{ value: string; class?: HTMLAttributes['class'] }>();
</script>
