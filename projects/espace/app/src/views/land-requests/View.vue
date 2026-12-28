<template>
  <section class="flex flex-col gap-6">
    <div class="flex flex-col gap-1">
      <div class="flex flex-row items-center justify-between gap-4">
        <h1 class="text-2xl font-bold">{{ t('title') }}</h1>
        <RouterLink :to="{ name: ROUTE_LAND_REQUEST_NEW.name }">
          <Button
            size="sm"
            :label="t('request')"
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
      :has-active-filters="hasActiveFilters"
      @update="update"
      @reset="reset"
    />

    <QueryState
      :is-pending="isPending"
      :is-error="isLoadingError"
      :is-empty="requests.length === 0"
      :empty-text="hasActiveFilters ? t('empty_filtered') : t('empty')"
      :error-text="t('error')"
      @retry="refetch()"
    >
      <div
        class="flex flex-col gap-3 transition-opacity"
        :class="{ 'opacity-50': isPlaceholderData }"
      >
        <RouterLink
          v-for="request in requests"
          :key="request.uuid"
          :to="{ name: ROUTE_LAND_REQUEST.name, params: { uuid: request.uuid } }"
        >
          <LandRequestCard
            :request="request"
            class="w-full max-w-full! min-w-0!"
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
import { computed, useTemplateRef } from 'vue';
import { RouterLink } from 'vue-router';
import { keepPreviousData } from '@tanstack/vue-query';
import { AREA_REQUEST_STATE } from '@lychen/vue-business-espace-core/area-request/immutable/areaRequestState';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useGetInfiniteAreaRequests } from '@lychen/vue-business-espace-api/endpoints/area-request/get-area-requests';
import { Button } from '@lychen/vue-components-core/button';
import LandRequestCard from '@lychen/vue-business-espace-core/area-request/components/card/LandRequestCard.vue';
import CollectionFilters from '@/components/CollectionFilters.vue';
import QueryState from '@/components/QueryState.vue';
import { useCollectionFilters } from '@/composables/useCollectionFilters';
import { useAppI18n } from '@/i18n';
import { ROUTE_LAND_REQUEST } from '@/views/land-request';
import { ROUTE_LAND_REQUEST_NEW } from '@/views/land-request-form';
import { MESSAGES, TRANSLATION_KEY } from './i18n';

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });
const { t: appT } = useAppI18n();

const { filters, hasActiveFilters, apiQuery, update, reset } = useCollectionFilters();

// The collection also returns the user's own drafts: this screen is the public listing.
// The pages load one after the other, so the filters go without theirs: changing them starts
// over from the first page. No live updates: the API does not publish the requests on Mercure yet.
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
} = useGetInfiniteAreaRequests(
  () => {
    const { page: _page, ...query } = apiQuery.value;
    return { ...query, place: AREA_REQUEST_STATE.Active };
  },
  // Keep the current list on screen while a new search loads.
  { placeholderData: keepPreviousData },
);

const requests = computed(() => data.value?.pages.flatMap((page) => page.member) ?? []);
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
