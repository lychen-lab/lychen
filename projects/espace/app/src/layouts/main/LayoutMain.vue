<template>
  <div class="flex h-dvh flex-col">
    <main class="flex flex-col gap-8 p-4 pb-20">
      <RouterView />
    </main>
    <LayoutNavigationMain class="fixed bottom-0" />
  </div>
</template>

<script setup lang="ts">
import { useEspaceLiveUpdates } from '@lychen/vue-business-espace-api/mercure/useEspaceLiveUpdates';
import LayoutNavigationMain from '@/layouts/main/LayoutNavigationMain.vue';

// Every screen of the layout follows the changes anyone makes: its user is signed in.
useEspaceLiveUpdates();
</script>
