<template>
  <div
    :class="
      cn(
        'flex cursor-default flex-row items-center justify-center gap-2 rounded-md px-2 py-1 text-xs',
        VARIANT_VALUES[variant],
        propsClass,
      )
    "
  >
    <slot />
  </div>
</template>

<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

import { cn } from '@lychen/typescript-utils/tailwind/Cn';
import { VARIANT_VALUES, type VariantKey } from '.';

const { class: propsClass = undefined, variant = 'default' } = defineProps<{
  /**
   * Predefined variants
   */
  variant?: VariantKey;
  /**
   * CSS Class
   */
  class?: HTMLAttributes['class'];
}>();
</script>
