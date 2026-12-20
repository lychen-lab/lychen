<template>
  <footer class="flex items-center gap-3 rounded-2xl bg-surface-container p-4">
    <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-lime-100">
      <IconUser class="size-5 text-lime-700" />
    </div>
    <div class="flex flex-col gap-0.5 text-sm">
      <p
        class="font-semibold"
        data-host-name
      >
        {{ name ? t('proposed_by', { name }) : t('anonymous') }}
      </p>
      <p
        v-if="createdAt"
        class="text-xs text-on-surface/60"
      >
        {{ t('created_at', { date: d(createdAt, 'short') }) }}
      </p>
    </div>
  </footer>
</template>

<script lang="ts" setup>
import { computed } from 'vue';
import type { AreaProposal } from '@lychen/typescript-front-model-business/area/AreaProposal';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import IconUser from '@lychen/vue-icons/IconUser.vue';
import { MESSAGES, TRANSLATION_KEY } from './i18n';

/**
 * Who offers the space, as the API gives them: a first name and the initial of the last one
 * ("Camille T."), and the day of the listing. No rating: the API has none.
 */
const props = defineProps<{
  proposer?: AreaProposal['proposer'];
  createdAt?: AreaProposal['createdAt'];
}>();

const { t, d } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

const name = computed(() => {
  const first = props.proposer?.firstName?.trim();
  const initial = props.proposer?.lastName?.trim().charAt(0);
  return [first, initial ? `${initial.toUpperCase()}.` : undefined].filter(Boolean).join(' ');
});
</script>
