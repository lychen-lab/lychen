<template>
  <div class="flex min-h-dvh flex-col">
    <main class="flex flex-1 flex-col gap-8 p-4 pb-24 print:p-0">
      <RouterView />
    </main>
    <LayoutNavigationMain class="fixed inset-x-0 bottom-0 z-10 print:hidden" />
  </div>
</template>

<script setup lang="ts">
import LayoutNavigationMain from './LayoutNavigationMain.vue';
</script>
