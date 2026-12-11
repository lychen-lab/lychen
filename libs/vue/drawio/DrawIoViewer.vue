<template>
  <div
    class="component bg-on-surface-container outline-on-surface-container/60 flex flex-col items-center gap-4 rounded-3xl p-6 outline outline-offset-4 dark:bg-surface-container dark:outline-surface-container/60"
  >
    <small class="text-center italic md:hidden">{{ t('mobile_message') }}</small>
    <div
      class="mxgraph"
      style="max-width: 100%; border: 1px solid transparent"
      :data-mxgraph="mxgraph"
    ></div>
  </div>
</template>

<script setup lang="ts">
import { messages, TRANSLATION_KEY } from './i18n';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';

import { onMounted } from 'vue';

// The data-mxgraph value of the diagrams.net viewer: its options and the diagram's XML, as JSON.
defineProps<{ mxgraph: string }>();
onMounted(() => {
  const drawioScript = document.createElement('script');
  drawioScript.setAttribute('src', 'https://viewer.diagrams.net/js/viewer-static.min.js');
  document.head.appendChild(drawioScript);
});

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });
</script>

<style scoped>
.component {
  max-width: 100%;
}
</style>

<style>
.geDarkMode {
  border: 1px solid transparent !important;
}
</style>
