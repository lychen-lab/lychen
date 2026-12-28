<template>
  <RouterLink
    :to="{ name: routeName }"
    class="flex flex-col items-center justify-center"
  >
    <span class="relative">
      <slot name="icon" />
      <span
        v-if="badge"
        class="absolute -top-1.5 -right-2.5 min-w-4 rounded-full bg-negative px-1 text-center text-[0.6rem] leading-4 font-bold text-on-negative"
        aria-hidden="true"
        data-badge
        >{{ badge > 9 ? '9+' : badge }}</span
      >
    </span>
    <p class="text-[0.7rem] opacity-60">
      {{ label
      }}<span
        v-if="badge"
        class="sr-only"
      >
        ({{ badgeLabel }})</span
      >
    </p>
  </RouterLink>
</template>

<script lang="ts" setup>
defineProps<{
  label: string;
  routeName: string;
  /** How many things wait on the user there; nothing shows for 0. */
  badge?: number;
  /** What the badge counts, for a screen reader. */
  badgeLabel?: string;
}>();
</script>
