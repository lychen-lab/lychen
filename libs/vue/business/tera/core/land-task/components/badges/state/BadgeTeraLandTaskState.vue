<template>
  <Badge
    v-if="knownState"
    :class="classes[knownState]"
    class="uppercase"
  >
    <IconCircleDashed />
    {{ t(`property.state.${knownState}`) }}
  </Badge>
</template>

<script lang="ts" setup>
import { useLandTaskLabels } from '../../../i18n/useLandTaskLabels';

import Badge from '@lychen/vue-components-core/badge/Badge.vue';
import IconCircleDashed from '@lychen/vue-icons/IconCircleDashed.vue';

import { computed } from 'vue';
import { oneOf } from '@lychen/typescript-utils/transformers/oneOf';
import { LAND_TASK_STATE } from '../../../immutable/landTaskState';

const { t } = useLandTaskLabels();
const { state } = defineProps<{ state?: string | null }>();

const knownState = computed(() => oneOf(LAND_TASK_STATE, state));

const classes = {
  [LAND_TASK_STATE.ToBeDone]: 'bg-surface-container-high text-on-surface-container-high',
  [LAND_TASK_STATE.InProgress]: 'bg-secondary text-on-secondary',
  [LAND_TASK_STATE.Done]: 'bg-positive text-on-positive',
};
</script>
