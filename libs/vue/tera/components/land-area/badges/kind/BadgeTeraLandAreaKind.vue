<template>
  <div
    v-if="kind"
    class="flex flex-row items-center gap-2 rounded-md bg-secondary-container px-2 py-1 text-xs text-on-secondary-container uppercase"
  >
    {{ t(`property.kind.${kind}.default`) }}
  </div>
</template>

<script lang="ts" setup>
import { useLandAreaLabels } from '@lychen/vue-tera/composables/use-land-area-labels/useLandAreaLabels';

const { t } = useLandAreaLabels();
defineProps<{ kind?: string | null }>();
</script>
