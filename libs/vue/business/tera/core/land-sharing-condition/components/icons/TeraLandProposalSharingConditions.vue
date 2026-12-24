<template>
  <div
    v-if="sharingConditions"
    class="flex"
    :class="display === DISPLAY.Horizontal ? 'flex-row' : 'flex-col'"
  >
    <div
      v-for="(condition, index) in knownConditions"
      :key="condition"
      class="flex items-center gap-2 self-start rounded-2xl bg-surface-container-highest p-2"
      :class="`z-${index} ${iconsBorderClass} ${display === DISPLAY.Horizontal ? '-ml-2' : ''}`"
      :style="{
        background: `oklch(from var(--color-surface-container-highest) l calc(c * ${index}) h)`,
      }"
    >
      <Icon :icon="LAND_SHARING_CONDITION_ICON[condition]" />
      <span v-if="displayLabel && display === DISPLAY.Vertical">{{
        t(`property.sharing_conditions.options.${condition}`)
      }}</span>
    </div>
  </div>
</template>

<script lang="ts" setup>
import { useLandProposalLabels } from '../../../land-proposal/i18n/useLandProposalLabels';
import { type Display, DISPLAY } from '.';
import { computed } from 'vue';
import { oneOf } from '@lychen/typescript-utils/transformers/oneOf';
import { LAND_SHARING_CONDITION } from '../../immutable/landSharingCondition';
import { LAND_SHARING_CONDITION_ICON } from '../icon/IconLandSharingCondition';

const {
  display = DISPLAY.Horizontal,
  sharingConditions = [],
  iconsBorderClass = 'border-3 border-surface-container-low',
  displayLabel = false,
} = defineProps<{
  display?: Display;
  sharingConditions?: string[] | null;
  iconsBorderClass?: string;
  displayLabel?: boolean;
}>();

const { t } = useLandProposalLabels();

const knownConditions = computed(() =>
  (sharingConditions ?? [])
    .map((condition) => oneOf(LAND_SHARING_CONDITION, condition))
    .filter((condition) => condition !== undefined)
    .sort((a, b) => a.localeCompare(b)),
);
</script>
