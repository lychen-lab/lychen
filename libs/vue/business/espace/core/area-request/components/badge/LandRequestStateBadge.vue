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
import { AREA_REQUEST_STATE, type AreaRequestState } from '../../immutable/areaRequestState';
import { MESSAGES, TRANSLATION_KEY } from './i18n';

/** Where a request stands, in a word: nothing for a state the front does not know yet. */
const { state } = defineProps<{ state?: string | null }>();

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

const VARIANTS: Record<AreaRequestState, VariantKey> = {
  [AREA_REQUEST_STATE.Draft]: 'outline',
  [AREA_REQUEST_STATE.PendingValidation]: 'warning',
  [AREA_REQUEST_STATE.Active]: 'positive',
  [AREA_REQUEST_STATE.Archived]: 'default',
};

const knownState = computed(() => oneOf(AREA_REQUEST_STATE, state));
</script>
