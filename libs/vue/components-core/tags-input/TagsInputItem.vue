<template>
  <TagsInputItem
    v-bind="forwardedProps"
    :class="
      cn(
        'text-on-surface-container data-[state=active]:ring-ring ring-offset-background flex cursor-default items-center gap-2 rounded-md bg-surface-container py-1 pl-2 text-xs data-[state=active]:ring-2 data-[state=active]:ring-offset-2',
        props.class,
      )
    "
  >
    <slot />
  </TagsInputItem>
</template>

<script setup lang="ts">
import { cn } from '@lychen/typescript-utils/tailwind/Cn';
import { TagsInputItem, type TagsInputItemProps, useForwardProps } from 'reka-ui';

import { computed, type HTMLAttributes } from 'vue';

const props = defineProps<TagsInputItemProps & { class?: HTMLAttributes['class'] }>();

const delegatedProps = computed(() => {
  const { class: _, ...delegated } = props;

  return delegated;
});

const forwardedProps = useForwardProps(delegatedProps);
</script>
