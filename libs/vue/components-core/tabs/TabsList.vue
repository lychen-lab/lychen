<template>
  <TabsList
    v-bind="delegatedProps"
    :class="
      cn(
        'text-on-surface-container inline-flex items-center justify-center rounded-md bg-surface-container p-1',
        props.class,
      )
    "
  >
    <slot />
  </TabsList>
</template>

<script setup lang="ts">
import { cn } from '@lychen/typescript-utils/tailwind/Cn';
import { TabsList, type TabsListProps } from 'reka-ui';
import { computed, type HTMLAttributes } from 'vue';

const props = defineProps<TabsListProps & { class?: HTMLAttributes['class'] }>();

const delegatedProps = computed(() => {
  const { class: _, ...delegated } = props;

  return delegated;
});
</script>
