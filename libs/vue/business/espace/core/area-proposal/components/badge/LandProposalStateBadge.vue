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
import { AREA_PROPOSAL_STATE, type AreaProposalState } from '../../immutable/areaProposalState';
import { MESSAGES, TRANSLATION_KEY } from './i18n';

/** Where a proposal stands, in a word: nothing for a state the front does not know yet. */
const { state } = defineProps<{ state?: string | null }>();

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

const VARIANTS: Record<AreaProposalState, VariantKey> = {
  [AREA_PROPOSAL_STATE.Draft]: 'outline',
  [AREA_PROPOSAL_STATE.Verification]: 'warning',
  [AREA_PROPOSAL_STATE.Published]: 'positive',
  [AREA_PROPOSAL_STATE.Archived]: 'default',
};

const knownState = computed(() => oneOf(AREA_PROPOSAL_STATE, state));
</script>
