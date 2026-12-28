<template>
  <Badge class="bg-tertiary-container text-on-tertiary-container">
    {{ name }}
  </Badge>
</template>

<script setup lang="ts">
import Badge from '@lychen/vue-components-core/badge/Badge.vue';

defineProps<{ name?: string | null }>();
</script>
