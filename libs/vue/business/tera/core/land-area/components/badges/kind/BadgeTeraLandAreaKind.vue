<template>
  <div
    v-if="oneOf(LAND_AREA_KIND, kind)"
    class="flex flex-row items-center gap-2 rounded-md bg-secondary-container px-2 py-1 text-xs text-on-secondary-container uppercase"
  >
    {{ t(`property.kind.${kind}.default`) }}
  </div>
</template>

<script lang="ts" setup>
import { oneOf } from '@lychen/typescript-utils/transformers/oneOf';
import { LAND_AREA_KIND } from '../../../immutable/landAreaKind';
import { useLandAreaLabels } from '../../../i18n/useLandAreaLabels';

const { t } = useLandAreaLabels();
defineProps<{ kind?: string | null }>();
</script>
