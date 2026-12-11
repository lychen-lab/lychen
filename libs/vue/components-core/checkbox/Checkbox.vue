<template>
  <CheckboxRoot
    v-bind="forwarded"
    :class="
      cn(
        'peer ring-offset-background focus-visible:ring-ring size-4 shrink-0 rounded-sm border border-on-surface/40 focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 data-[state=checked]:bg-primary data-[state=checked]:text-on-primary',
        props.class,
      )
    "
  >
    <CheckboxIndicator class="flex size-full items-center justify-center text-current">
      <slot>
        <IconCheck class="size-4" />
      </slot>
    </CheckboxIndicator>
  </CheckboxRoot>
</template>

<script setup lang="ts">
import type { CheckboxRootEmits, CheckboxRootProps } from 'reka-ui';
import { cn } from '@lychen/typescript-utils/tailwind/Cn';
import { CheckboxIndicator, CheckboxRoot, useForwardPropsEmits } from 'reka-ui';
import { computed, type HTMLAttributes } from 'vue';
import IconCheck from '@lychen/vue-icons/IconCheck.vue';

const props = defineProps<CheckboxRootProps & { class?: HTMLAttributes['class'] }>();
const emits = defineEmits<CheckboxRootEmits>();

const delegatedProps = computed(() => {
  const { class: _, ...delegated } = props;

  return delegated;
});

const forwarded = useForwardPropsEmits(delegatedProps, emits);
</script>
