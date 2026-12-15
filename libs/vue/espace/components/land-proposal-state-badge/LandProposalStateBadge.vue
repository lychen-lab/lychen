<template>
  <Badge
    :variant="variant"
    :data-state="state"
  >
    {{ t(state ?? 'unknown') }}
  </Badge>
</template>

<script lang="ts" setup>
import { computed } from 'vue';
import {
  AREA_PROPOSAL_STATE,
  type AreaProposal,
} from '@lychen/typescript-front-model-business/area/AreaProposal';
import { Badge, type VariantKey } from '@lychen/vue-components-core/badge';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { MESSAGES, TRANSLATION_KEY } from './i18n';

/** Where a proposal stands, in a word: a state the front does not know yet reads "unknown". */
const props = defineProps<{ state: AreaProposal['state'] }>();

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

const VARIANTS: Record<NonNullable<AreaProposal['state']>, VariantKey> = {
  [AREA_PROPOSAL_STATE.Draft]: 'outline',
  [AREA_PROPOSAL_STATE.Verification]: 'warning',
  [AREA_PROPOSAL_STATE.Published]: 'positive',
  [AREA_PROPOSAL_STATE.Archived]: 'default',
};

const variant = computed<VariantKey>(() => (props.state ? VARIANTS[props.state] : 'default'));
</script>
