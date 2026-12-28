<template>
  <div
    v-if="knownState"
    :class="classes[knownState]"
    class="flex flex-row items-center gap-2 rounded-md px-2 py-1 text-xs uppercase"
  >
    {{ t(`property.state.${knownState}`) }}
  </div>
</template>

<script setup lang="ts">
import { useLandMemberInvitationLabels } from '../../i18n/useLandMemberInvitationLabels';
import { computed } from 'vue';
import { oneOf } from '@lychen/typescript-utils/transformers/oneOf';
import { LAND_MEMBER_INVITATION_STATE } from '../../immutable/landMemberInvitationState';

const { t } = useLandMemberInvitationLabels();
const { state } = defineProps<{ state?: string | null }>();

const knownState = computed(() => oneOf(LAND_MEMBER_INVITATION_STATE, state));

const classes = {
  [LAND_MEMBER_INVITATION_STATE.Pending]:
    'bg-surface-container-high text-on-surface-container-high',
  [LAND_MEMBER_INVITATION_STATE.Refused]: 'bg-negative text-on-negative',
  [LAND_MEMBER_INVITATION_STATE.Accepted]: 'bg-positive text-on-positive',
};
</script>
