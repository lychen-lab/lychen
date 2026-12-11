<template>
  <Primitive
    :as="as"
    :class="
      cn(
        'text-on-surface-container flex flex-col rounded-3xl bg-surface-container-low p-6 duration-300 ease-in-out',
        hoverable ? 'cursor-pointer hover:shadow-md hover:shadow-on-surface/10' : '',
        props.class,
      )
    "
  >
    <slot />
  </Primitive>
</template>

<script setup lang="ts">
import { Primitive, type PrimitiveProps } from 'reka-ui';
import type { HTMLAttributes } from 'vue';

import { cn } from '@lychen/typescript-utils/tailwind/Cn';

interface Props extends PrimitiveProps {
  class?: HTMLAttributes['class'];
  hoverable?: boolean;
}
const props = withDefaults(defineProps<Props>(), {
  as: 'div',
  class: undefined,
  hoverable: false,
});
</script>
