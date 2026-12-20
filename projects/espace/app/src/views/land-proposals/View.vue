<template>
  <section class="flex flex-col gap-6">
    <div class="flex flex-col gap-1">
      <div class="flex flex-row items-center justify-between gap-4">
        <h1 class="text-2xl font-bold">{{ t('title') }}</h1>
        <RouterLink :to="{ name: ROUTE_LAND_PROPOSAL_NEW.name }">
          <Button
            size="sm"
            :label="t('propose')"
          />
        </RouterLink>
      </div>
      <p
        v-if="data"
        class="text-sm text-on-surface/60"
      >
        {{ t('count', totalItems) }}
      </p>
    </div>

    <CollectionFilters
      :filters="filters"
      :has-active-filters="anyFilter"
      @update="update"
      @reset="resetAll"
    />
    <LandProposalFilters
      :filters="searchFilters"
      :locating="locating"
      :location-error="locationError"
      @update="updateSearch"
      @locate="locate"
    />

    <QueryState
      :is-pending="isPending"
      :is-error="isLoadingError"
      :is-empty="proposals.length === 0"
      :empty-text="anyFilter ? t('empty_filtered') : t('empty')"
      :error-text="t('error')"
      @retry="refetch()"
    >
      <template #empty-action>
        <p class="text-sm text-on-surface/60">{{ t('request_hint') }}</p>
        <RouterLink :to="{ name: ROUTE_LAND_REQUESTS.name }">
          <Button
            variant="outline"
            size="sm"
            :label="t('request')"
          />
        </RouterLink>
      </template>
      <div
        class="grid grid-cols-2 gap-3 transition-opacity"
        :class="{ 'opacity-50': isPlaceholderData }"
      >
        <RouterLink
          v-for="proposal in proposals"
          :key="proposal.id"
          :to="{ name: ROUTE_LAND_PROPOSAL.name, params: { uuid: proposal.id } }"
          class="contents"
        >
          <LandProposalCard
            :proposal="proposal"
            :image="coverImage(proposal)"
            :clickable="true"
            :display-city="true"
            :display-favorite-button="true"
            :is-favorite="isFavorite(proposal.id)"
            class="w-full max-w-full! min-w-0!"
            @favorite="toggleFavorite(proposal.id)"
          />
        </RouterLink>
      </div>

      <Button
        v-if="isFetchNextPageError"
        class="self-center"
        @click="fetchNextPage()"
      >
        {{ appT('state.retry') }}
      </Button>
      <div
        v-else-if="hasNextPage && !isFetching"
        ref="sentinel"
        class="h-px"
      />
      <p
        v-if="isFetchingNextPage"
        class="text-center text-sm text-on-surface/60"
        role="status"
      >
        {{ appT('state.loading') }}
      </p>
    </QueryState>
  </section>
</template>

<script lang="ts" setup>
import { useIntersectionObserver } from '@vueuse/core';
import { computed, ref, useTemplateRef } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import { keepPreviousData } from '@tanstack/vue-query';
import { AREA_PROPOSAL_STATE } from '@lychen/typescript-front-model-business/area/AreaProposal';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useGetInfiniteAreaProposals } from '@lychen/vue-espace-api/endpoint/area-proposal/get-area-proposals';
import { Button } from '@lychen/vue-components-core/button';
import LandProposalCard from '@lychen/vue-espace/components/land-proposal-card/LandProposalCard.vue';
import LandProposalFilters from '@lychen/vue-espace/components/land-proposal-filters/LandProposalFilters.vue';
import type { LandProposalSearchFilters } from '@lychen/vue-espace/components/land-proposal-filters/landProposalFilters';
import CollectionFilters from '@/components/CollectionFilters.vue';
import QueryState from '@/components/QueryState.vue';
import { useCollectionFilters } from '@/composables/useCollectionFilters';
import { useFavorites } from '@/composables/useFavorites';
import { coverImage } from '@/helpers/cards';
import { useAppI18n } from '@/i18n';
import { ROUTE_LAND_PROPOSAL } from '@/views/land-proposal';
import { ROUTE_LAND_PROPOSAL_NEW } from '@/views/land-proposal-form';
import { ROUTE_LAND_REQUESTS } from '@/views/land-requests';
import { MESSAGES, TRANSLATION_KEY } from './i18n';
import {
  hasProposalFilters,
  readProposalFilters,
  toApiQuery,
  writeProposalFilters,
} from './proposalFilters';

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });
const { t: appT } = useAppI18n();

const route = useRoute();
const router = useRouter();
const { filters, hasActiveFilters, apiQuery, update } = useCollectionFilters();

// The filters on the details sit in the URL too (`proposalFilters`), next to those of every
// listing: a search around a point is shared, reloaded and navigated back to as the others.
const searchFilters = computed(() => readProposalFilters(route.query));
const anyFilter = computed(() => hasActiveFilters.value || hasProposalFilters(searchFilters.value));

function updateSearch(changes: Partial<LandProposalSearchFilters>) {
  if ('near' in changes && changes.near === undefined) {
    locationError.value = undefined;
  }
  void router.replace({
    query: {
      ...writeProposalFilters(route.query, { ...searchFilters.value, ...changes }),
      page: undefined,
    },
  });
}

function resetAll() {
  locationError.value = undefined;
  void router.replace({ query: {} });
}

// "Around me": where the browser says the person is, to about a kilometre. They may refuse.
const locating = ref(false);
const locationError = ref<string>();
const LOCATION_OPTIONS = { maximumAge: 10 * 60 * 1000, timeout: 10_000 };

function locate() {
  if (!('geolocation' in navigator)) {
    locationError.value = t('location_unavailable');
    return;
  }
  locating.value = true;
  locationError.value = undefined;
  navigator.geolocation.getCurrentPosition(
    ({ coords }) => {
      locating.value = false;
      updateSearch({ near: { latitude: coords.latitude, longitude: coords.longitude } });
    },
    (failure) => {
      locating.value = false;
      locationError.value =
        failure.code === failure.PERMISSION_DENIED
          ? t('location_denied')
          : t('location_unavailable');
    },
    LOCATION_OPTIONS,
  );
}
const { isFavorite, toggleFavorite } = useFavorites();

// The collection also returns the user's own drafts: this screen is the public listing.
// The pages load one after the other, so the filters go without theirs: changing them starts
// over from the first page.
// Live: any proposal created, edited or deleted, by anyone, refetches every loaded page.
const {
  data,
  isPending,
  isLoadingError,
  isPlaceholderData,
  isFetching,
  isFetchingNextPage,
  isFetchNextPageError,
  hasNextPage,
  fetchNextPage,
  refetch,
} = useGetInfiniteAreaProposals(
  () => {
    const { page: _page, ...query } = apiQuery.value;
    return { ...query, ...toApiQuery(searchFilters.value), place: AREA_PROPOSAL_STATE.Published };
  },
  {
    live: true,
    // Keep the current list on screen while a new search loads.
    placeholderData: keepPreviousData,
  },
);

const proposals = computed(() => data.value?.pages.flatMap((page) => page.member) ?? []);
const totalItems = computed(() => data.value?.pages.at(-1)?.totalItems ?? 0);

// The sentinel is only there while a next page can be loaded, so it is observed anew after
// each one: pages too short to push it off the screen load the next one. It is gone after an
// error, or the same request would be sent again and again.
useIntersectionObserver(
  useTemplateRef<HTMLElement>('sentinel'),
  ([entry]) => {
    if (entry?.isIntersecting) {
      void fetchNextPage();
    }
  },
  { rootMargin: '400px' },
);
</script>
