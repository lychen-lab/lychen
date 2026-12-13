<template>
  <div :class="cn('glow-border relative', $props.class)">
    <div
      :style="childStyles"
      :class="
        cn(
          `glow-border before:absolute before:inset-0 before:aspect-square before:size-full before:rounded-(--border-radius) before:bg-size-[300%_300%] before:p-(--border-width) before:opacity-50 before:will-change-[background-position] before:content-['']`,
          'before:mask-exclude! before:[-webkit-mask-composite:xor]! before:[mask:var(--mask-linear-gradient)]',
        )
      "
    ></div>
    <slot />
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { cn } from '@lychen/typescript-utils/tailwind/Cn';

interface Props {
  borderRadius?: string;
  color?: string | Array<string>;
  borderWidth?: number;
  duration?: number;
  class?: string;
}

const props = withDefaults(defineProps<Props>(), {
  borderRadius: '0.5rem',
  color: '#FFF',
  borderWidth: 2,
  duration: 10,
  class: undefined,
});

const childStyles = computed(() => ({
  '--border-width': `${props.borderWidth}px`,
  '--border-radius': `${props.borderRadius}`,
  '--glow-pulse-duration': `${props.duration}s`,
  '--mask-linear-gradient': `linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0)`,
  '--background-radial-gradient': `radial-gradient(circle, transparent, ${
    props.color instanceof Array ? props.color.join(',') : props.color
  }, transparent)`,
}));
</script>

<style scoped>
.glow-border::before {
  animation: glow-pulse var(--glow-pulse-duration) infinite linear;
  background-image: var(--background-radial-gradient);
}

@keyframes glow-pulse {
  0% {
    background-position: 0% 0%;
  }
  50% {
    background-position: 100% 100%;
  }
  100% {
    background-position: 0% 0%;
  }
}
</style>
