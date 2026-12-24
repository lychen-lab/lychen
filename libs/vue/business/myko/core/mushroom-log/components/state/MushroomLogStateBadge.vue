<template>
  <Badge
    v-if="knownState"
    :variant="VARIANT_BY_STATE[knownState]"
  >
    {{ mushroomLogStateLabel(state) }}
  </Badge>
</template>

<script lang="ts" setup>
import { computed } from 'vue';

import { oneOf } from '@lychen/typescript-utils/transformers/oneOf';
import { MUSHROOM_LOG_STATE, type MushroomLogState } from '../../immutable/mushroomLogState';
import { Badge, type VariantKey } from '@lychen/vue-components-core/badge';

import { useMushroomLabels } from '../../i18n/useMushroomLabels';

/**
 * A log's state as a badge. Renders nothing for a state this front does not know.
 */
const props = defineProps<{ state?: string | null }>();

const knownState = computed(() => oneOf(MUSHROOM_LOG_STATE, props.state));

// Quiet when the log is waiting or retired, green when it produces.
const VARIANT_BY_STATE: Record<MushroomLogState, VariantKey> = {
  [MUSHROOM_LOG_STATE.Prepared]: 'outline',
  [MUSHROOM_LOG_STATE.Incubating]: 'tertiary',
  [MUSHROOM_LOG_STATE.Fruiting]: 'positive',
  [MUSHROOM_LOG_STATE.Retired]: 'default',
};

const { mushroomLogStateLabel } = useMushroomLabels();
</script>
