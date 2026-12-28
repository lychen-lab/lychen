<template>
  <section class="flex flex-col gap-6">
    <div class="flex flex-row items-center justify-between gap-4">
      <h1 class="text-2xl font-bold">{{ t('title') }}</h1>
      <RouterLink :to="{ name: ROUTE_LAND_PROPOSAL_NEW.name }">
        <Button
          size="sm"
          :label="t('propose')"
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
            >{{ countOf(tab) }}</span
          >
        </TabsTrigger>
      </TabsList>
    </Tabs>

    <p
      v-if="proposals.isPending.value"
      class="text-sm text-on-surface/60"
    >
      {{ t('loading') }}
    </p>
    <p
      v-else-if="proposals.isLoadingError.value"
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
        v-for="proposal in items"
        :key="proposal.uuid"
      >
        <RouterLink
          :to="{ name: ROUTE_MY_LAND_PROPOSAL.name, params: { uuid: proposal.uuid } }"
          class="flex flex-col gap-2 rounded-3xl border border-on-surface/5 bg-surface-container-low p-4 hover:shadow-md"
        >
          <div class="flex flex-row items-start justify-between gap-3">
            <h2 class="font-bold">{{ proposal.title }}</h2>
            <LandProposalStateBadge :state="proposal.place" />
          </div>
          <p class="line-clamp-2 text-sm text-on-surface/70">{{ proposal.description }}</p>
          <p
            v-if="proposal.city"
            class="text-xs text-on-surface/60"
          >
            {{ proposal.city }}
          </p>
        </RouterLink>
      </li>
    </ul>

    <Button
      v-if="proposals.isFetchNextPageError.value"
      class="self-center"
      variant="outline"
      :label="t('retry')"
      @click="proposals.fetchNextPage()"
    />
    <Button
      v-else-if="proposals.hasNextPage.value"
      class="self-center"
      variant="outline"
      :label="t('load_more')"
      :loading="proposals.isFetchingNextPage.value"
      @click="proposals.fetchNextPage()"
    />
  </section>
</template>

<script lang="ts" setup>
import { computed } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import {
  AREA_PROPOSAL_STATE,
  type AreaProposalState,
} from '@lychen/vue-business-espace-core/area-proposal/immutable/areaProposalState';
import LandProposalStateBadge from '@lychen/vue-business-espace-core/area-proposal/components/badge/LandProposalStateBadge.vue';
import { Button } from '@lychen/vue-components-core/button';
import { Tabs, TabsList, TabsTrigger } from '@lychen/vue-components-core/tabs';
import { useGetAreaProposalStateCounts } from '@lychen/vue-business-espace-api/endpoints/area-proposal/get-area-proposal-state-counts';
import { useGetInfiniteAreaProposals } from '@lychen/vue-business-espace-api/endpoints/area-proposal/get-area-proposals';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import IconPlus from '@lychen/vue-icons/IconPlus.vue';
import { ROUTE_LAND_PROPOSAL_NEW } from '@/views/land-proposal-form';
import { ROUTE_MY_LAND_PROPOSAL } from '@/views/my-land-proposal';
import { MESSAGES, TRANSLATION_KEY } from './i18n';

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

const TABS: AreaProposalState[] = [
  AREA_PROPOSAL_STATE.Draft,
  AREA_PROPOSAL_STATE.Verification,
  AREA_PROPOSAL_STATE.Published,
  AREA_PROPOSAL_STATE.Archived,
];

const route = useRoute();
const router = useRouter();

// The tab is in the URL (`?state=verification`): back from a proposal, the same tab shows.
const state = computed<AreaProposalState>({
  get: () => TABS.find((tab) => tab === route.query.state) ?? AREA_PROPOSAL_STATE.Draft,
  set: (value) => void router.replace({ query: { ...route.query, state: value } }),
});

// Live: a proposal submitted, published or sent back moves to its tab, and the counts follow,
// without a reload.
const counts = useGetAreaProposalStateCounts({ mine: true });
const proposals = useGetInfiniteAreaProposals(() => ({
  mine: true,
  place: state.value,
  'order[createdAt]': 'desc' as const,
}));

// The API leaves out a state no proposal is in: 0, but nothing is known before it answers.
function countOf(tab: AreaProposalState): number | string {
  const { value } = counts.data;
  return value ? (value.counts?.[tab] ?? 0) : '–';
}

const items = computed(() => proposals.data.value?.pages.flatMap((page) => page.member) ?? []);
</script>
