<template>
  <Badge
    v-if="state"
    :variant="VARIANT_BY_STATE[state]"
  >
    {{ mushroomLogStateLabel(state) }}
  </Badge>
</template>

<script lang="ts" setup>
import {
  MUSHROOM_LOG_STATE,
  type MushroomLogState,
} from '@lychen/typescript-front-model-business/mushroom/MushroomLog';
import { Badge, type VariantKey } from '@lychen/vue-components-core/badge';

import { useMushroomLabels } from '../../composables/use-mushroom-labels/useMushroomLabels';

/**
 * A log's state as a badge. Renders nothing for a state this front does not know (`undefined`).
 */
defineProps<{ state?: MushroomLogState }>();

// Quiet when the log is waiting or retired, green when it produces.
const VARIANT_BY_STATE: Record<MushroomLogState, VariantKey> = {
  [MUSHROOM_LOG_STATE.Prepared]: 'outline',
  [MUSHROOM_LOG_STATE.Incubating]: 'tertiary',
  [MUSHROOM_LOG_STATE.Fruiting]: 'positive',
  [MUSHROOM_LOG_STATE.Retired]: 'default',
};

const { mushroomLogStateLabel } = useMushroomLabels();
</script>
