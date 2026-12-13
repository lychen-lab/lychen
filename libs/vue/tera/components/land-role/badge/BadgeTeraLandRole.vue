<template>
  <Badge class="bg-tertiary-container text-on-tertiary-container">
    {{ landRole.name }}
  </Badge>
</template>

<script setup lang="ts">
import type { LandRole } from '@lychen/typescript-front-model-business/land/LandRole';
import Badge from '@lychen/vue-components-core/badge/Badge.vue';

defineProps<{ landRole: Pick<LandRole, 'name'> }>();
</script>
