<template>
  <section class="flex flex-col gap-6">
    <div class="flex flex-col gap-1">
      <h1 class="text-2xl font-bold">{{ t('title') }}</h1>
      <p class="text-sm text-on-surface/60">{{ t('subtitle') }}</p>
    </div>

    <Tabs
      :model-value="tab"
      class="flex flex-col gap-4"
      @update:model-value="selectTab"
    >
      <TabsList class="grid w-full grid-cols-2">
        <TabsTrigger :value="MODERATION_TAB.Proposals">
          {{ t('tabs.proposals') }}
          <Badge
            v-if="proposals.total !== undefined"
            :variant="proposals.total > 0 ? 'warning' : 'default'"
          >
            <span aria-hidden="true">{{ proposals.total }}</span>
            <span class="sr-only">{{ t('tabs.waiting', proposals.total) }}</span>
          </Badge>
        </TabsTrigger>
        <TabsTrigger :value="MODERATION_TAB.Requests">
          {{ t('tabs.requests') }}
          <Badge
            v-if="requests.total !== undefined"
            :variant="requests.total > 0 ? 'warning' : 'default'"
          >
            <span aria-hidden="true">{{ requests.total }}</span>
            <span class="sr-only">{{ t('tabs.waiting', requests.total) }}</span>
          </Badge>
        </TabsTrigger>
      </TabsList>

      <TabsContent :value="MODERATION_TAB.Proposals">
        <ModerationQueueList
          :queue="proposals"
          :tab="MODERATION_TAB.Proposals"
          :empty-text="t('queue.empty_proposals')"
        />
      </TabsContent>
      <TabsContent :value="MODERATION_TAB.Requests">
        <ModerationQueueList
          :queue="requests"
          :tab="MODERATION_TAB.Requests"
          :empty-text="t('queue.empty_requests')"
        />
      </TabsContent>
    </Tabs>
  </section>
</template>

<script lang="ts" setup>
import { computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { Badge } from '@lychen/vue-components-core/badge';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@lychen/vue-components-core/tabs';
import { MODERATION_TAB, toModerationTab } from '.';
import { MESSAGES, TRANSLATION_KEY } from './i18n';
import ModerationQueueList from './ModerationQueueList.vue';
import { useModerationQueues } from './useModerationQueues';

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

const route = useRoute();
const router = useRouter();

// The tab is in the URL, so that coming back from a listing opens the queue it was in.
const tab = computed(() => toModerationTab(route.query.tab));

function selectTab(value: string | number) {
  void router.replace({ query: { ...route.query, tab: toModerationTab(value) } });
}

// Both queues load at once: each tab shows how many listings wait in it.
const { proposals, requests } = useModerationQueues();
</script>
