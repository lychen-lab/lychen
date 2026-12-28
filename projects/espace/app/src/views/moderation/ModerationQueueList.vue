<template>
  <QueryState
    :is-pending="queue.isPending"
    :is-error="queue.isLoadingError"
    :is-empty="queue.items.length === 0"
    :empty-text="emptyText"
    :error-text="t('queue.error')"
    @retry="queue.refetch()"
  >
    <ul class="flex flex-col gap-2">
      <li
        v-for="item in queue.items"
        :key="item.uuid"
      >
        <RouterLink
          :to="{ name: ROUTE_MODERATION_LISTING.name, params: { tab, uuid: item.uuid } }"
          class="flex flex-col gap-1 rounded-2xl bg-surface-container p-4 transition hover:bg-surface-container/70"
        >
          <p class="font-semibold">{{ item.title }}</p>
          <p class="flex flex-wrap gap-x-3 text-xs text-on-surface/60">
            <span v-if="item.author">{{ t('queue.by', { name: item.author }) }}</span>
            <span v-if="item.city">{{ item.city }}</span>
            <span v-if="item.createdAt">{{
              t('queue.created_at', { date: d(new Date(item.createdAt), 'short') })
            }}</span>
          </p>
        </RouterLink>
      </li>
    </ul>

    <Button
      v-if="queue.isFetchNextPageError"
      class="self-center"
      @click="queue.fetchNextPage()"
    >
      {{ appT('state.retry') }}
    </Button>
    <div
      v-else-if="queue.hasNextPage && !queue.isFetching"
      ref="sentinel"
      class="h-px"
    />
    <p
      v-if="queue.isFetchingNextPage"
      class="text-center text-sm text-on-surface/60"
      role="status"
    >
      {{ appT('state.loading') }}
    </p>
  </QueryState>
</template>

<script lang="ts" setup>
import { useIntersectionObserver } from '@vueuse/core';
import { useTemplateRef } from 'vue';
import { RouterLink } from 'vue-router';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { Button } from '@lychen/vue-components-core/button';
import QueryState from '@/components/QueryState.vue';
import { useAppI18n } from '@/i18n';
import { ROUTE_MODERATION_LISTING } from '@/views/moderation-listing';
import type { ModerationTab } from '.';
import { MESSAGES, TRANSLATION_KEY } from './i18n';
import type { ModerationQueue } from './useModerationQueues';

/** One moderation queue, page after page, each listing leading to its review. */
const { queue } = defineProps<{
  queue: ModerationQueue;
  tab: ModerationTab;
  emptyText: string;
}>();

const { t, d } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });
const { t: appT } = useAppI18n();

// As in the public lists: the sentinel is there while a next page can be loaded, and gone
// after an error, so that the same request is not sent again and again.
useIntersectionObserver(
  useTemplateRef<HTMLElement>('sentinel'),
  ([entry]) => {
    if (entry?.isIntersecting) {
      void queue.fetchNextPage();
    }
  },
  { rootMargin: '400px' },
);
</script>
