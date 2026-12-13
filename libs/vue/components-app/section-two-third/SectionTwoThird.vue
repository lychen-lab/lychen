<template>
  <section
    class="flex flex-col-reverse gap-4 md:grid md:h-full md:grid-cols-[2fr_1fr] md:grid-rows-1"
  >
    <div :class="cn('flex flex-col gap-4', mainClass)">
      <BaseHeading v-if="title">{{ title }}</BaseHeading>
      <slot />
    </div>
    <div
      :class="
        cn(
          'min-h-50 rounded-xl bg-secondary-container p-4 text-on-secondary-container md:min-h-full',
          sideClass,
        )
      "
    >
      <slot name="side"></slot>
    </div>
  </section>
</template>

<script lang="ts" setup>
import { cn } from '@lychen/typescript-utils/tailwind/Cn';
import { BaseHeading } from '../base-heading';

defineProps<{ title?: string; mainClass?: string; sideClass?: string }>();
</script>

<style lang="css" scoped></style>
