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
  AREA_REQUEST_STATE,
  type AreaRequest,
} from '@lychen/typescript-front-model-business/area/AreaRequest';
import { Badge, type VariantKey } from '@lychen/vue-components-core/badge';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { MESSAGES, TRANSLATION_KEY } from './i18n';

/** Where a request stands, in a word: a state the front does not know yet reads "unknown". */
const props = defineProps<{ state: AreaRequest['state'] }>();

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

const VARIANTS: Record<NonNullable<AreaRequest['state']>, VariantKey> = {
  [AREA_REQUEST_STATE.Draft]: 'outline',
  [AREA_REQUEST_STATE.PendingValidation]: 'warning',
  [AREA_REQUEST_STATE.Active]: 'positive',
  [AREA_REQUEST_STATE.Archived]: 'default',
};

const variant = computed<VariantKey>(() => (props.state ? VARIANTS[props.state] : 'default'));
</script>
