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

import { LandTaskState as State } from '@lychen/typescript-tera-api-sdk/enums';

const { t } = useLandTaskLabels();
defineProps<{ state: State }>();

const classes = {
  [State.to_be_done]: 'bg-surface-container-high text-on-surface-container-high',
  [State.in_progress]: 'bg-secondary text-on-secondary',
  [State.done]: 'bg-positive text-on-positive',
};
</script>
