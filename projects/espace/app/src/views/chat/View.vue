<template>
  <section class="flex flex-col gap-4">
    <header class="flex flex-row items-center gap-3">
      <Button
        variant="ghost"
        icon-only
        :aria-label="t('back')"
        @click="goBack"
      >
        <template #icon>
          <IconArrowLeft class="size-5" />
        </template>
      </Button>
      <div class="flex min-w-0 flex-1 flex-col">
        <h1 class="truncate text-lg leading-tight font-bold">
          {{ match?.proposalTitle || t('title') }}
        </h1>
        <p
          v-if="otherParty"
          class="truncate text-xs text-on-surface/60"
        >
          {{ t('with', { name: otherParty }) }}
        </p>
      </div>
      <AreaMatchStateBadge
        v-if="match"
        :state="match.place"
      />
    </header>

    <!-- A failed refetch keeps the conversation, and what is being written in it. -->
    <QueryState
      :is-pending="isPending"
      :is-error="isError && (!match || isNotFound)"
      :error-text="isNotFound ? t('not_found') : t('error')"
      @retry="refetch()"
    >
      <template v-if="match">
        <RouterLink
          :to="{ name: ROUTE_LAND_PROPOSAL.name, params: { uuid: match.proposalId } }"
          class="self-start text-sm font-medium text-primary underline"
        >
          {{ t('see_space') }}
        </RouterLink>

        <!-- Where it stands, and what happens next, from the user's side. -->
        <p
          class="rounded-2xl bg-surface-container p-3 text-sm"
          data-status
        >
          {{ status }}
        </p>

        <div
          v-if="transitions.length"
          class="flex flex-row flex-wrap gap-2"
          data-actions
        >
          <template v-if="confirming">
            <Button
              :variant="confirming === AREA_MATCH_TRANSITION.Agree ? 'default' : 'negative'"
              :loading="isChanging"
              :data-confirm="confirming"
              :label="t(`confirm.${confirming}`)"
              @click="apply(confirming)"
            />
            <Button
              variant="ghost"
              :disabled="isChanging"
              :label="t('confirm.back')"
              @click="confirming = undefined"
            />
          </template>
          <template v-else>
            <Button
              v-for="transition in transitions"
              :key="transition"
              :variant="TRANSITION_VARIANTS[transition]"
              :loading="isChanging && changing === transition"
              :disabled="isChanging"
              :data-transition="transition"
              :label="t(`action.${transition}`)"
              @click="ask(transition)"
            />
          </template>
        </div>
        <p
          v-if="actionError"
          role="alert"
          class="text-sm text-negative"
        >
          {{ t(`action_error.${actionError}`) }}
        </p>

        <div class="flex flex-col gap-3">
          <Button
            v-if="messages.hasNextPage.value"
            class="self-center"
            variant="outline"
            size="sm"
            :label="t('older')"
            :loading="messages.isFetchingNextPage.value"
            @click="messages.fetchNextPage()"
          />
          <!-- New messages are announced, the older ones loaded on demand are not. -->
          <QueryState
            :is-pending="messages.isPending.value"
            :is-error="messages.isError.value && !messages.data.value"
            :error-text="t('messages_error')"
            @retry="messages.refetch()"
          >
            <ol
              class="flex flex-col gap-2"
              aria-live="polite"
              aria-relevant="additions"
              :aria-label="t('conversation')"
            >
              <li
                v-if="!messages.hasNextPage.value"
                :class="bubble(match.myRole === AREA_MATCH_ROLE.Requester)"
                data-introduction
              >
                <span class="text-xs font-medium opacity-70">{{ t('introduction') }}</span>
                <span class="whitespace-pre-line">{{ match.introduction }}</span>
              </li>
              <li
                v-for="message in chronological"
                :key="message.uuid"
                :ref="(element) => message.uuid === newestUuid && (newest = element as HTMLElement)"
                :class="bubble(message.mine === true)"
                :data-message="message.uuid"
              >
                <span class="sr-only">{{ message.mine ? t('you') : otherParty }}</span>
                <!-- Plain text, never HTML: the API stores what the party typed. -->
                <span class="whitespace-pre-line">{{ message.content }}</span>
                <time
                  v-if="message.createdAt"
                  class="self-end text-[0.65rem] opacity-60"
                  :datetime="message.createdAt"
                >
                  {{ d(new Date(message.createdAt), 'time') }}
                </time>
              </li>
            </ol>
          </QueryState>
        </div>

        <ChatComposer
          v-if="isConversationOpen(match.place)"
          @send="sendMessage"
        />
        <p
          v-if="sendError"
          role="alert"
          class="text-sm text-negative"
        >
          {{ t(sendError) }}
        </p>
      </template>
    </QueryState>
  </section>
</template>

<script lang="ts" setup>
import { useDocumentVisibility } from '@vueuse/core';
import { computed, nextTick, ref, watch } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import { oneOf } from '@lychen/typescript-utils/transformers/oneOf';
import { AREA_MATCH_ROLE } from '@lychen/vue-business-espace-core/area-match/immutable/areaMatchRole';
import { AREA_MATCH_STATE } from '@lychen/vue-business-espace-core/area-match/immutable/areaMatchState';
import {
  AREA_MATCH_TRANSITION,
  availableTransitions,
  isConversationOpen,
  type AreaMatchTransition,
} from '@lychen/typescript-espace/area-match/areaMatchRules';
import { Button, type VariantKey } from '@lychen/vue-components-core/button';
import AreaMatchStateBadge from '@lychen/vue-business-espace-core/area-match/components/badge/AreaMatchStateBadge.vue';
import { useAcceptAreaMatch } from '@lychen/vue-business-espace-api/endpoints/area-match/accept-area-match';
import { useAgreeAreaMatch } from '@lychen/vue-business-espace-api/endpoints/area-match/agree-area-match';
import { useCancelAreaMatch } from '@lychen/vue-business-espace-api/endpoints/area-match/cancel-area-match';
import { useDeclineAreaMatch } from '@lychen/vue-business-espace-api/endpoints/area-match/decline-area-match';
import { useGetAreaMatch } from '@lychen/vue-business-espace-api/endpoints/area-match/get-area-match';
import { useMarkAreaMatchRead } from '@lychen/vue-business-espace-api/endpoints/area-match/mark-area-match-read';
import { useSendAreaMatchMessage } from '@lychen/vue-business-espace-api/endpoints/area-match/send-area-match-message';
import { useGetInfiniteAreaMatchMessages } from '@lychen/vue-business-espace-api/endpoints/area-match-message/get-area-match-messages';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import IconArrowLeft from '@lychen/vue-icons/IconArrowLeft.vue';
import QueryState from '@/components/QueryState.vue';
import { isNotFoundError } from '@/helpers/errors';
import { ROUTE_CHATS } from '@/views/chats';
import { ROUTE_LAND_PROPOSAL } from '@/views/land-proposal';
import ChatComposer from './ChatComposer.vue';
import { actionErrorKey, sendErrorKey } from './chatErrors';
import { MESSAGES, TRANSLATION_KEY } from './i18n';

const { t, d } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

const route = useRoute();
const router = useRouter();
const uuid = computed(() => String(route.params.uuid));

const {
  data: match,
  isPending,
  isError,
  error,
  refetch,
} = useGetAreaMatch(uuid, {
  // A contact that does not exist, or is not the user's, will not appear by asking again.
  retry: (failureCount, failure) => !isNotFoundError(failure) && failureCount < 3,
});
const isNotFound = computed(() => isNotFoundError(error.value));
const messages = useGetInfiniteAreaMatchMessages(uuid);

const otherParty = computed(() =>
  match.value?.myRole === AREA_MATCH_ROLE.Owner
    ? match.value.requesterFirstName
    : match.value?.ownerFirstName,
);

const status = computed(() => {
  const current = match.value;
  const state = oneOf(AREA_MATCH_STATE, current?.place);
  const role = oneOf(AREA_MATCH_ROLE, current?.myRole);
  if (!current || !state || !role) {
    return '';
  }
  return t(`status.${role}.${state}`, {
    name: otherParty.value ?? t('someone'),
    date: current.respondBy ? d(new Date(current.respondBy), 'long') : '',
  });
});

// The pages come newest first: the conversation reads oldest first.
const chronological = computed(() =>
  (messages.data.value?.pages ?? []).flatMap((page) => page.member).reverse(),
);
const newestUuid = computed(() => chronological.value.at(-1)?.uuid);
const newest = ref<HTMLElement>();

// A new message (not an older page) brings the conversation down to it.
watch(newestUuid, async (current, previous) => {
  if (current && current !== previous) {
    await nextTick();
    newest.value?.scrollIntoView({ block: 'end', behavior: previous ? 'smooth' : 'auto' });
  }
});

// What the other party wrote is read once it is on a screen someone looks at. Each newest message
// is marked once: it does not insist when that fails, and the next message marks them all.
const markRead = useMarkAreaMatchRead();
const visibility = useDocumentVisibility();
const newestUnread = computed(
  () => chronological.value.findLast((message) => !message.mine && !message.readAt)?.uuid,
);
let markedUpTo: string | undefined;
watch(
  [newestUnread, visibility, markRead.isPending],
  ([unread, visible, isMarking]) => {
    if (unread && unread !== markedUpTo && visible === 'visible' && !isMarking) {
      markedUpTo = unread;
      markRead.mutate(uuid.value);
    }
  },
  { immediate: true },
);

// ------------------------------------------------------------ the transitions
const TRANSITION_VARIANTS: Record<AreaMatchTransition, VariantKey> = {
  [AREA_MATCH_TRANSITION.Accept]: 'default',
  [AREA_MATCH_TRANSITION.Agree]: 'default',
  [AREA_MATCH_TRANSITION.Decline]: 'outline',
  [AREA_MATCH_TRANSITION.Cancel]: 'outline',
};
/** The changes asked again before they are made: those that end the contact for good. */
const CONFIRMED: AreaMatchTransition[] = [
  AREA_MATCH_TRANSITION.Decline,
  AREA_MATCH_TRANSITION.Cancel,
  AREA_MATCH_TRANSITION.Agree,
];

const mutations = {
  [AREA_MATCH_TRANSITION.Accept]: useAcceptAreaMatch(),
  [AREA_MATCH_TRANSITION.Decline]: useDeclineAreaMatch(),
  [AREA_MATCH_TRANSITION.Cancel]: useCancelAreaMatch(),
  [AREA_MATCH_TRANSITION.Agree]: useAgreeAreaMatch(),
};

const transitions = computed(() => (match.value ? availableTransitions(match.value) : []));
const confirming = ref<AreaMatchTransition>();
const changing = ref<AreaMatchTransition>();
const actionError = ref<ReturnType<typeof actionErrorKey>>();
const isChanging = computed(() => Object.values(mutations).some((m) => m.isPending.value));

function ask(transition: AreaMatchTransition) {
  actionError.value = undefined;
  if (CONFIRMED.includes(transition)) {
    confirming.value = transition;
    return;
  }
  void apply(transition);
}

async function apply(transition: AreaMatchTransition) {
  changing.value = transition;
  try {
    await mutations[transition].mutateAsync(uuid.value);
  } catch (failure) {
    actionError.value = actionErrorKey(failure);
  } finally {
    changing.value = undefined;
    confirming.value = undefined;
  }
}

// ------------------------------------------------------------ writing
const send = useSendAreaMatchMessage();
const sendError = ref<ReturnType<typeof sendErrorKey>>();

async function sendMessage(content: string, done: (sent: boolean) => void) {
  sendError.value = undefined;
  try {
    await send.mutateAsync({ matchUuid: uuid.value, body: { content } });
    done(true);
  } catch (failure) {
    sendError.value = sendErrorKey(failure);
    done(false);
  }
}

function bubble(mine: boolean) {
  return [
    'flex max-w-[85%] flex-col gap-1 rounded-2xl px-3 py-2 text-sm break-words',
    mine
      ? 'self-end rounded-br-sm bg-primary text-on-primary'
      : 'self-start rounded-bl-sm bg-surface-container',
  ];
}

// Opened from a link, there is no previous screen to go back to.
function goBack() {
  if (window.history.state?.back) {
    router.back();
  } else {
    void router.replace({ name: ROUTE_CHATS.name });
  }
}
</script>
