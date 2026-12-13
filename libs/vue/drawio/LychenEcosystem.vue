<template>
  <DrawIoViewer :mxgraph="mxgraph" />
</template>

<script setup lang="ts">
import DrawIoViewer from './DrawIoViewer.vue';
import { VIEWER_OPTIONS } from './viewerOptions';
import xml from './diagrams/lychen-ecosystem.drawio?raw';

const mxgraph = JSON.stringify({ ...VIEWER_OPTIONS, xml });
</script>
