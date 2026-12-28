<template>
  <Badge
    v-if="knownState"
    :variant="VARIANTS[knownState]"
    :data-state="knownState"
  >
    {{ t(knownState) }}
  </Badge>
</template>

<script lang="ts" setup>
import { computed } from 'vue';
import { oneOf } from '@lychen/typescript-utils/transformers/oneOf';
import { Badge, type VariantKey } from '@lychen/vue-components-core/badge';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { AREA_MATCH_STATE, type AreaMatchState } from '../../immutable/areaMatchState';
import { MESSAGES, TRANSLATION_KEY } from './i18n';

/** Where a contact stands, in a word: nothing for a state the front does not know yet. */
const { state } = defineProps<{ state?: string | null }>();

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

const VARIANTS: Record<AreaMatchState, VariantKey> = {
  [AREA_MATCH_STATE.Requested]: 'warning',
  [AREA_MATCH_STATE.Accepted]: 'positive',
  [AREA_MATCH_STATE.Agreed]: 'positive',
  [AREA_MATCH_STATE.Declined]: 'outline',
  [AREA_MATCH_STATE.Cancelled]: 'outline',
  [AREA_MATCH_STATE.Expired]: 'outline',
};

const knownState = computed(() => oneOf(AREA_MATCH_STATE, state));
</script>
