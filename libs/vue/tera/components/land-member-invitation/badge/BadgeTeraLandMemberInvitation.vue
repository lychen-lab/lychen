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
import {
  LAND_MEMBER_INVITATION_STATE,
  type LandMemberInvitationState,
} from '@lychen/typescript-front-model-business/land/LandMemberInvitation';

const { t } = useLandMemberInvitationLabels();
defineProps<{ state: LandMemberInvitationState }>();

const classes = {
  [LAND_MEMBER_INVITATION_STATE.Pending]:
    'bg-surface-container-high text-on-surface-container-high',
  [LAND_MEMBER_INVITATION_STATE.Refused]: 'bg-negative text-on-negative',
  [LAND_MEMBER_INVITATION_STATE.Accepted]: 'bg-positive text-on-positive',
};
</script>
