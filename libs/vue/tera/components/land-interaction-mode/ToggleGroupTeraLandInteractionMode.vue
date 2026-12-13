<template>
  <ToggleGroup
    v-model="model"
    type="multiple"
  >
    <Tooltip
      v-for="interactionModeOption in interactionModes"
      :key="interactionModeOption"
    >
      <TooltipTrigger>
        <ToggleGroupItem
          size="sm"
          :value="interactionModeOption"
          :aria-label="interactionModeOption"
        >
          <Icon :icon="LAND_INTERACTION_MODE_ICON[interactionModeOption]" />
        </ToggleGroupItem>
      </TooltipTrigger>
      <TooltipContent>
        {{ t(`property.preferred_interaction_mode.options.${interactionModeOption}`) }}
      </TooltipContent>
    </Tooltip>
  </ToggleGroup>
</template>

<script setup lang="ts">
import { ToggleGroup, ToggleGroupItem } from '@lychen/vue-components-core/toggle-group';

import {
  LAND_INTERACTION_MODE,
  type LandInteractionMode,
} from '@lychen/typescript-front-model-business/land/LandInteractionMode';
import { LAND_INTERACTION_MODE_ICON } from '@lychen/vue-tera/components/icons/IconLandInteractionMode';

import { Tooltip, TooltipContent, TooltipTrigger } from '@lychen/vue-components-core/tooltip';
import { useLandProposalLabels } from '@lychen/vue-tera/composables/use-land-proposal-labels/useLandProposalLabels';

const model = defineModel<LandInteractionMode[]>({ default: () => [] });

const interactionModes = Object.values(LAND_INTERACTION_MODE);

const { t } = useLandProposalLabels();
</script>
