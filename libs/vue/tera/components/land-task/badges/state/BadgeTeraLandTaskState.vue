<template>
  <Badge
    :class="classes[state]"
    class="uppercase"
  >
    <IconCircleDashed />
    {{ t(`property.state.${state}`) }}
  </Badge>
</template>

<script lang="ts" setup>
import { useLandTaskLabels } from '@lychen/vue-tera/composables/use-land-task-labels/useLandTaskLabels';

import Badge from '@lychen/vue-components-core/badge/Badge.vue';
import IconCircleDashed from '@lychen/vue-icons/IconCircleDashed.vue';

import {
  LAND_TASK_STATE,
  type LandTaskState,
} from '@lychen/typescript-front-model-business/land/LandTask';

const { t } = useLandTaskLabels();
defineProps<{ state: LandTaskState }>();

const classes = {
  [LAND_TASK_STATE.ToBeDone]: 'bg-surface-container-high text-on-surface-container-high',
  [LAND_TASK_STATE.InProgress]: 'bg-secondary text-on-secondary',
  [LAND_TASK_STATE.Done]: 'bg-positive text-on-positive',
};
</script>
