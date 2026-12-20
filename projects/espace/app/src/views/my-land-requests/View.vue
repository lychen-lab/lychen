<template>
  <section class="flex flex-col gap-6">
    <div class="flex flex-row items-center justify-between gap-4">
      <h1 class="text-2xl font-bold">{{ t('title') }}</h1>
      <RouterLink :to="{ name: ROUTE_LAND_REQUEST_NEW.name }">
        <Button
          size="sm"
          :label="t('request')"
        >
          <template #icon>
            <IconPlus class="size-4" />
          </template>
        </Button>
      </RouterLink>
    </div>

    <Tabs
      v-model="state"
      :aria-label="t('tabs_label')"
    >
      <TabsList class="grid w-full grid-cols-2 gap-1 sm:grid-cols-4">
        <TabsTrigger
          v-for="tab in TABS"
          :key="tab"
          :value="tab"
        >
          <span>{{ t(`tab.${tab}`) }}</span>
          <span
            class="text-xs text-on-surface/60"
            :data-count="tab"
            >{{ counts.data.value?.byState[tab] ?? '–' }}</span
          >
        </TabsTrigger>
      </TabsList>
    </Tabs>

    <p
      v-if="requests.isPending.value"
      class="text-sm text-on-surface/60"
    >
      {{ t('loading') }}
    </p>
    <p
      v-else-if="requests.isLoadingError.value"
      role="alert"
      class="text-sm text-negative"
    >
      {{ t('load_error') }}
    </p>
    <p
      v-else-if="items.length === 0"
      class="text-sm text-on-surface/60"
    >
      {{ t(`empty.${state}`) }}
    </p>
    <ul
      v-else
      class="flex flex-col gap-3"
    >
      <li
        v-for="request in items"
        :key="request.id"
      >
        <RouterLink
          :to="{ name: ROUTE_MY_LAND_REQUEST.name, params: { uuid: request.id } }"
          class="flex flex-col gap-2 rounded-3xl border border-on-surface/5 bg-surface-container-low p-4 hover:shadow-md"
        >
          <div class="flex flex-row items-start justify-between gap-3">
            <h2 class="font-bold">{{ request.title }}</h2>
            <LandRequestStateBadge :state="request.state" />
          </div>
          <p class="line-clamp-2 text-sm text-on-surface/70">{{ request.description }}</p>
          <p
            v-if="request.city"
            class="text-xs text-on-surface/60"
          >
            {{ request.city }}
          </p>
        </RouterLink>
      </li>
    </ul>

    <Button
      v-if="requests.isFetchNextPageError.value"
      class="self-center"
      variant="outline"
      :label="t('retry')"
      @click="requests.fetchNextPage()"
    />
    <Button
      v-else-if="requests.hasNextPage.value"
      class="self-center"
      variant="outline"
      :label="t('load_more')"
      :loading="requests.isFetchingNextPage.value"
      @click="requests.fetchNextPage()"
    />
  </section>
</template>

<script lang="ts" setup>
import { computed } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import {
  AREA_REQUEST_STATE,
  type AreaRequestState,
} from '@lychen/typescript-front-model-business/area/AreaRequest';
import LandRequestStateBadge from '@lychen/vue-espace/components/land-request-state-badge/LandRequestStateBadge.vue';
import { Button } from '@lychen/vue-components-core/button';
import { Tabs, TabsList, TabsTrigger } from '@lychen/vue-components-core/tabs';
import { useGetAreaRequestStateCounts } from '@lychen/vue-espace-api/endpoint/area-request/get-area-request-state-counts';
import { useGetInfiniteAreaRequests } from '@lychen/vue-espace-api/endpoint/area-request/get-area-requests';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import IconPlus from '@lychen/vue-icons/IconPlus.vue';
import { ROUTE_LAND_REQUEST_NEW } from '@/views/land-request-form';
import { ROUTE_MY_LAND_REQUEST } from '@/views/my-land-request';
import { MESSAGES, TRANSLATION_KEY } from './i18n';

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

const TABS: AreaRequestState[] = [
  AREA_REQUEST_STATE.Draft,
  AREA_REQUEST_STATE.PendingValidation,
  AREA_REQUEST_STATE.Active,
  AREA_REQUEST_STATE.Archived,
];

const route = useRoute();
const router = useRouter();

// The tab is in the URL (`?state=active`): back from a request, the same tab shows.
const state = computed<AreaRequestState>({
  get: () => TABS.find((tab) => tab === route.query.state) ?? AREA_REQUEST_STATE.Draft,
  set: (value) => void router.replace({ query: { ...route.query, state: value } }),
});

// Not live: the API does not publish the requests on Mercure yet. A request the user submits or
// archives here moves to its tab all the same (the mutations refetch the lists and the counts);
// one moderation approves shows on the next visit.
const counts = useGetAreaRequestStateCounts({ mine: true });
const requests = useGetInfiniteAreaRequests(() => ({
  mine: true,
  place: state.value,
  'order[createdAt]': 'desc' as const,
}));

const items = computed(() => requests.data.value?.pages.flatMap((page) => page.member) ?? []);
</script>
