<template>
  <section class="flex flex-col gap-6">
    <h1 class="text-2xl font-bold">{{ t('title') }}</h1>

    <Tabs
      v-model="role"
      :aria-label="t('tabs_label')"
    >
      <TabsList class="grid w-full grid-cols-3 gap-1">
        <TabsTrigger
          v-for="tab in TABS"
          :key="tab"
          :value="tab"
        >
          {{ t(`tab.${tab}`) }}
        </TabsTrigger>
      </TabsList>
    </Tabs>

    <QueryState
      :is-pending="isPending"
      :is-error="isError"
      :is-empty="matches.length === 0"
      :empty-text="t(`empty.${role}`)"
      :error-text="t('error')"
      @retry="refetch()"
    >
      <template #empty-action>
        <RouterLink
          v-if="role !== TAB.Received"
          :to="{ name: ROUTE_LAND_PROPOSALS.name }"
          class="text-sm font-medium text-primary underline"
        >
          {{ t('find_space') }}
        </RouterLink>
      </template>

      <ul class="flex flex-col gap-3">
        <li
          v-for="match in matches"
          :key="match.id"
        >
          <RouterLink
            :to="{ name: ROUTE_CHAT.name, params: { uuid: match.id } }"
            class="block rounded-3xl hover:shadow-md focus-visible:outline-2 focus-visible:outline-primary"
          >
            <AreaMatchCard :match="match" />
          </RouterLink>
        </li>
      </ul>
      <CollectionPagination
        :page="page"
        :total-items="data?.totalItems ?? 0"
        @update:page="page = $event"
      />
    </QueryState>
  </section>
</template>

<script lang="ts" setup>
import { computed } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import { AREA_MATCH_ROLE } from '@lychen/typescript-front-model-business/area/AreaMatch';
import { Tabs, TabsList, TabsTrigger } from '@lychen/vue-components-core/tabs';
import AreaMatchCard from '@lychen/vue-espace/components/area-match-card/AreaMatchCard.vue';
import { useGetAreaMatches } from '@lychen/vue-espace-api/endpoint/area-match/get-area-matches';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import CollectionPagination from '@/components/CollectionPagination.vue';
import QueryState from '@/components/QueryState.vue';
import { ITEMS_PER_PAGE } from '@/composables/useCollectionFilters';
import { ROUTE_CHAT } from '@/views/chat';
import { ROUTE_LAND_PROPOSALS } from '@/views/land-proposals';
import { MESSAGES, TRANSLATION_KEY } from './i18n';

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

/** Every contact, those received on the user's proposals, those they asked for. */
const TAB = { All: 'all', Received: 'received', Sent: 'sent' } as const;
type Tab = (typeof TAB)[keyof typeof TAB];
const TABS: Tab[] = [TAB.All, TAB.Received, TAB.Sent];
const ROLE_OF_TAB = {
  [TAB.All]: undefined,
  [TAB.Received]: AREA_MATCH_ROLE.Owner,
  [TAB.Sent]: AREA_MATCH_ROLE.Requester,
} as const;

const route = useRoute();
const router = useRouter();

// The tab and the page are in the URL: back from a conversation, the same ones show.
const role = computed<Tab>({
  get: () => TABS.find((tab) => tab === route.query.tab) ?? TAB.All,
  set: (value) => void router.replace({ query: { tab: value } }),
});
const page = computed<number>({
  get: () => Math.max(1, Number(route.query.page) || 1),
  set: (value) => void router.replace({ query: { ...route.query, page: String(value) } }),
});

// Live: a new request, an answer or a message moves its conversation up, without a reload.
const { data, isPending, isError, refetch } = useGetAreaMatches(
  () => ({ role: ROLE_OF_TAB[role.value], page: page.value, itemsPerPage: ITEMS_PER_PAGE }),
  { live: true },
);
const matches = computed(() => data.value?.member ?? []);
</script>
