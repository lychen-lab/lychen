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
  AREA_MATCH_STATE,
  type AreaMatch,
} from '@lychen/typescript-front-model-business/area/AreaMatch';
import { Badge, type VariantKey } from '@lychen/vue-components-core/badge';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { MESSAGES, TRANSLATION_KEY } from './i18n';

/** Where a contact stands, in a word: a state the front does not know yet reads "unknown". */
const props = defineProps<{ state: AreaMatch['state'] }>();

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

const VARIANTS: Record<NonNullable<AreaMatch['state']>, VariantKey> = {
  [AREA_MATCH_STATE.Requested]: 'warning',
  [AREA_MATCH_STATE.Accepted]: 'positive',
  [AREA_MATCH_STATE.Agreed]: 'positive',
  [AREA_MATCH_STATE.Declined]: 'outline',
  [AREA_MATCH_STATE.Cancelled]: 'outline',
  [AREA_MATCH_STATE.Expired]: 'outline',
};

const variant = computed<VariantKey>(() => (props.state ? VARIANTS[props.state] : 'default'));
</script>
