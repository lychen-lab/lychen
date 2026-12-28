<template>
  <div
    :class="
      cn(
        'absolute top-1/2 -left-3 flex size-6 cursor-pointer items-center justify-center rounded-full border-3 border-surface bg-surface-container-low hover:bg-surface-container-highest',
        props.class,
      )
    "
    @click="expanded = !expanded"
  >
    <IconChevronLeft
      class="text-xs"
      :class="{
        'rotate-180': !expanded,
      }"
    />
  </div>
</template>

<script lang="ts" setup>
import { cn } from '@lychen/typescript-utils/tailwind/Cn';
import IconChevronLeft from '@lychen/vue-icons/IconChevronLeft.vue';
import { inject, type HTMLAttributes } from 'vue';
import { INJECTION_KEY_NAVIGATION_EXPANDED } from '.';

const props = defineProps<{ class?: HTMLAttributes['class'] }>();

const expanded = inject(INJECTION_KEY_NAVIGATION_EXPANDED);
</script>
