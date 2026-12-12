<template>
  <ToggleGroup
    v-model="model"
    type="multiple"
  >
    <Tooltip
      v-for="(sharingConditionOption, index) in [...sharingConditions].sort((a, b) =>
        a.localeCompare(b),
      )"
      :key="sharingConditionOption"
    >
      <TooltipTrigger>
        <ToggleGroupItem
          size="sm"
          class="rounded-2xl"
          :value="sharingConditionOption"
          :aria-label="sharingConditionOption"
          :style="
            model.includes(sharingConditionOption)
              ? {}
              : {
                  background: `oklch(from var(--color-surface-container-highest) l calc(c * ${index}) h)`,
                }
          "
        >
          <Icon :icon="LAND_SHARING_CONDITION_ICON[sharingConditionOption]" />
        </ToggleGroupItem>
      </TooltipTrigger>
      <TooltipContent
        class=""
        :style="{
          background: `oklch(from var(--color-surface-container-highest) l calc(c * ${index}) h)`,
        }"
      >
        {{ t(`property.sharing_conditions.options.${sharingConditionOption}`) }}
      </TooltipContent>
    </Tooltip>
  </ToggleGroup>
</template>

<script setup lang="ts">
import { ToggleGroup, ToggleGroupItem } from '@lychen/vue-components-core/toggle-group';

import {
  LAND_SHARING_CONDITION,
  type LandSharingCondition,
} from '@lychen/typescript-front-model-business/land/LandSharingCondition';
import { LAND_SHARING_CONDITION_ICON } from '@lychen/vue-tera/components/icons/IconLandSharingCondition';
import { Tooltip, TooltipContent, TooltipTrigger } from '@lychen/vue-components-core/tooltip';
import { useLandProposalLabels } from '@lychen/vue-tera/composables/use-land-proposal-labels/useLandProposalLabels';

const model = defineModel<LandSharingCondition[]>({ default: () => [] });

const sharingConditions = Object.values(LAND_SHARING_CONDITION);

const { t } = useLandProposalLabels();
</script>
