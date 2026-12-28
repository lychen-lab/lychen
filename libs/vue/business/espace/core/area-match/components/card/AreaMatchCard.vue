<template>
  <article
    class="flex flex-col gap-2 rounded-3xl border border-on-surface/5 bg-surface-container-low p-4"
    :data-match="match.uuid"
  >
    <div class="flex flex-row items-start justify-between gap-3">
      <h2 class="font-bold">{{ match.proposalTitle || t('untitled') }}</h2>
      <AreaMatchStateBadge :state="match.place" />
    </div>
    <p
      v-if="otherParty"
      class="text-xs text-on-surface/60"
      data-other-party
    >
      {{ t(match.myRole === AREA_MATCH_ROLE.Owner ? 'from' : 'to', { name: otherParty }) }}
    </p>
    <!-- Plain text, never HTML: the API stores what the party typed. -->
    <p
      class="line-clamp-2 text-sm text-on-surface/70"
      data-preview
    >
      {{ match.lastMessage ?? match.introduction }}
    </p>
    <div class="flex flex-row items-center justify-between gap-3 text-xs text-on-surface/60">
      <time
        v-if="date"
        :datetime="date.toISOString()"
      >
        {{ d(date, 'short') }}
      </time>
      <span class="flex flex-row items-center gap-2">
        <span
          v-if="toAnswer"
          class="rounded-full bg-warning px-2 py-0.5 font-medium text-on-warning"
          data-to-answer
        >
          {{ t('to_answer') }}
        </span>
        <span
          v-if="unread > 0"
          class="rounded-full bg-primary px-2 py-0.5 font-medium text-on-primary"
          :aria-label="t('unread', { count: unread }, unread)"
          data-unread
        >
          {{ unread }}
        </span>
      </span>
    </div>
  </article>
</template>

<script lang="ts" setup>
import { computed } from 'vue';
import {
  AREA_MATCH_TRANSITION,
  availableTransitions,
} from '@lychen/typescript-espace/area-match/areaMatchRules';
import { toDate } from '@lychen/typescript-utils/transformers/toDate';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { AREA_MATCH_ROLE } from '../../immutable/areaMatchRole';
import AreaMatchStateBadge from '../badge/AreaMatchStateBadge.vue';
import { MESSAGES, TRANSLATION_KEY } from './i18n';

/**
 * A contact in a list of conversations: the proposal, the other party, the latest message (or
 * the introduction), what waits on the user (a request to answer, unread messages).
 */
const props = defineProps<{
  match: {
    uuid: string;
    place?: string | null;
    proposalTitle?: string | null;
    introduction?: string | null;
    requesterFirstName?: string | null;
    ownerFirstName?: string | null;
    /** The user's side: the proposal's owner, or the requester. */
    myRole?: string | null;
    unreadMessages?: number | null;
    lastMessage?: string | null;
    lastMessageAt?: string | null;
    respondBy?: string | null;
    createdAt?: string | null;
  };
}>();

const { t, d } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

const otherParty = computed(() =>
  props.match.myRole === AREA_MATCH_ROLE.Owner
    ? props.match.requesterFirstName
    : props.match.ownerFirstName,
);
const date = computed(() => toDate(props.match.lastMessageAt ?? props.match.createdAt));
const unread = computed(() => props.match.unreadMessages ?? 0);
const toAnswer = computed(() =>
  availableTransitions(props.match).includes(AREA_MATCH_TRANSITION.Accept),
);
</script>
