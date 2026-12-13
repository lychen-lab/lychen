<template>
  <span
    :class="cn('font-lexend text-xl leading-5 font-bold tracking-wide antialiased', props.class)"
    >lychen</span
  >
</template>

<script lang="ts" setup>
import { cn } from '@lychen/typescript-utils/tailwind/Cn';
import { type HTMLAttributes } from 'vue';

const props = defineProps<{ class?: HTMLAttributes['class'] }>();
</script>
