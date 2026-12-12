<template>
  <div
    :class="classes[state]"
    class="flex flex-row items-center gap-2 rounded-md px-2 py-1 text-xs uppercase"
  >
    {{ t(`property.state.${state}`) }}
  </div>
</template>

<script setup lang="ts">
import { useLandMemberInvitationLabels } from '@lychen/vue-tera/composables/use-land-member-invitation-labels/useLandMemberInvitationLabels';
import { LandMemberInvitationState as State } from '@lychen/typescript-tera-api-sdk/enums';

const { t } = useLandMemberInvitationLabels();
defineProps<{ state: State }>();

const classes = {
  [State.pending]: 'bg-surface-container-high text-on-surface-container-high',
  [State.refused]: 'bg-negative text-on-negative',
  [State.accepted]: 'bg-positive text-on-positive',
};
</script>
