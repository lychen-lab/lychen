<template>
  <Card
    hoverable
    class="grid items-center gap-4 md:grid-cols-[auto_1fr_auto_auto]"
  >
    <div class="flex size-12 items-center justify-center rounded-full bg-surface-container-high">
      <IconFence class="p-2" />
    </div>

    <div class="flex flex-col">
      <div class="flex flex-row gap-2">
        <Badge
          v-if="landCity"
          size="sm"
          variant="outline"
        >
          <IconMapPin />
          {{ landCity }}
        </Badge>
        <Badge
          v-if="expirationDate"
          size="sm"
          :variant="isCloseToExpire ? 'warning' : 'default'"
        >
          <IconClock />
          {{ d(new Date(expirationDate), 'short') }}
        </Badge>
      </div>
      <BaseHeading variant="h3">{{ title }}</BaseHeading>
      <div class="flex flex-row gap-2 opacity-70">
        <p>{{ landName }}</p>
        <p v-if="landSurface">• {{ tLand('property.surface.default', landSurface) }}</p>
        <p v-if="landAltitude">
          •
          <IconMountain />
          {{ tLand('property.altitude.default', landAltitude) }}
        </p>
      </div>
    </div>

    <TeraLandProposalSharingConditions
      v-if="sharingConditions"
      :sharing-conditions="sharingConditions"
    />

    <div>
      <Tooltip>
        <TooltipTrigger>
          <Icon
            v-if="interactionMode"
            :icon="LAND_INTERACTION_MODE_ICON[interactionMode]"
            class="p-2"
          />
        </TooltipTrigger>
        <TooltipContent>
          {{ t(`property.preferred_interaction_mode.options.${interactionMode}`) }}
        </TooltipContent>
      </Tooltip>
    </div>
  </Card>
</template>

<script lang="ts" setup>
import { computed, defineAsyncComponent } from 'vue';
import { oneOf } from '@lychen/typescript-utils/transformers/oneOf';
import { toDate } from '@lychen/typescript-utils/transformers/toDate';

import { useLandProposalLabels } from '../../i18n/useLandProposalLabels';
import { useLandLabels } from '../../../land/i18n/useLandLabels';

import { Tooltip, TooltipContent, TooltipTrigger } from '@lychen/vue-components-core/tooltip';
import IconClock from '@lychen/vue-icons/IconClock.vue';
import IconMountain from '@lychen/vue-icons/IconMountain.vue';
import IconMapPin from '@lychen/vue-icons/IconMapPin.vue';
import IconFence from '@lychen/vue-icons/IconFence.vue';
import TeraLandProposalSharingConditions from '../../../land-sharing-condition/components/icons/TeraLandProposalSharingConditions.vue';
import { LAND_INTERACTION_MODE_ICON } from '../../../land-interaction-mode/components/icon/IconLandInteractionMode';
import { LAND_INTERACTION_MODE } from '../../../land-interaction-mode/immutable/landInteractionMode';
import { useCloseToExpire } from '../../../common/composables/use-close-to-expire';

const Card = defineAsyncComponent(() => import('@lychen/vue-components-core/card/Card.vue'));

const BaseHeading = defineAsyncComponent(
  () => import('@lychen/vue-components-app/base-heading/BaseHeading.vue'),
);

const Badge = defineAsyncComponent(() => import('@lychen/vue-components-core/badge/Badge.vue'));

const props = defineProps<{
  /**
   * The main title of the land proposal card.
   */
  title?: string | null;
  /**
   * The name of the associated land.
   */
  landName?: string | null;
  /**
   * The surface area of the land (e.g., in square meters).
   */
  landSurface?: number | null;
  /**
   * The altitude of the land (e.g., in meters).
   */
  landAltitude?: number | null;
  /**
   * The city where the land is located.
   */
  landCity?: string | null;
  /**
   * The expiration date of the proposal.
   */
  expirationDate?: string | null;
  /**
   * The preferred mode of interaction.
   */
  preferredInteractionMode?: string | null;
  /**
   * An array of sharing conditions applicable to the land proposal.
   */
  sharingConditions?: string[] | null;
}>();

const { t, d } = useLandProposalLabels();
const { t: tLand } = useLandLabels();

const { isCloseToExpire } = useCloseToExpire(toDate(props.expirationDate));

const interactionMode = computed(() =>
  oneOf(LAND_INTERACTION_MODE, props.preferredInteractionMode),
);
</script>
