<template>
  <Card
    hoverable
    class="grid items-center gap-4 md:grid-cols-[auto_1fr_auto_auto]"
  >
    <div class="flex size-12 items-center justify-center rounded-full bg-surface-container-high">
      <IconUser class="p-2" />
    </div>
    <div class="flex flex-col">
      <BaseHeading variant="h3">{{ title }}</BaseHeading>
      <div class="flex flex-row gap-2 opacity-70">
        <Badge
          v-if="city"
          size="sm"
          variant="outline"
        >
          <IconMapPin />
          {{ city }}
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

import { useLandProposalLabels } from '../../../land-proposal/i18n/useLandProposalLabels';

import { Tooltip, TooltipContent, TooltipTrigger } from '@lychen/vue-components-core/tooltip';
import IconClock from '@lychen/vue-icons/IconClock.vue';
import IconUser from '@lychen/vue-icons/IconUser.vue';
import IconMapPin from '@lychen/vue-icons/IconMapPin.vue';
import TeraLandProposalSharingConditions from '../../../land-sharing-condition/components/icons/TeraLandProposalSharingConditions.vue';
import { LAND_INTERACTION_MODE } from '../../../land-interaction-mode/immutable/landInteractionMode';
import { LAND_INTERACTION_MODE_ICON } from '../../../land-interaction-mode/components/icon/IconLandInteractionMode';
import { useCloseToExpire } from '../../../common/composables/use-close-to-expire';

const Card = defineAsyncComponent(() => import('@lychen/vue-components-core/card/Card.vue'));

const BaseHeading = defineAsyncComponent(
  () => import('@lychen/vue-components-app/base-heading/BaseHeading.vue'),
);

const Badge = defineAsyncComponent(() => import('@lychen/vue-components-core/badge/Badge.vue'));

const props = defineProps<{
  /**
   * The main title of the land request card.
   */
  title?: string | null;
  /**
   * The city where the land is requested.
   */
  city?: string | null;
  /**
   * The expiration date of the request.
   */
  expirationDate?: string | null;
  /**
   * The preferred mode of interaction for the request.
   */
  preferredInteractionMode?: string | null;
  /**
   * An array of sharing conditions applicable to the land request.
   */
  sharingConditions?: string[] | null;
}>();

const { t, d } = useLandProposalLabels();

const { isCloseToExpire } = useCloseToExpire(toDate(props.expirationDate));

const interactionMode = computed(() =>
  oneOf(LAND_INTERACTION_MODE, props.preferredInteractionMode),
);
</script>
