<template>
  <section class="flex flex-col gap-6">
    <div class="flex flex-col gap-1">
      <h1 class="text-2xl font-bold">{{ t('title') }}</h1>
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
      :is-error="isError"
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
      <CollectionPagination
        :page="filters.page"
        :total-items="totalItems"
        @update:page="goToPage"
      />
    </QueryState>
  </section>
</template>

<script lang="ts" setup>
import { computed } from 'vue';
import { RouterLink } from 'vue-router';
import { keepPreviousData } from '@tanstack/vue-query';
import { AREA_REQUEST_STATE } from '@lychen/vue-business-espace-core/area-request/immutable/areaRequestState';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useGetAreaRequests } from '@lychen/vue-business-espace-api/endpoints/area-request/get-area-requests';
import LandRequestCard from '@lychen/vue-business-espace-core/area-request/components/card/LandRequestCard.vue';
import CollectionFilters from '@/components/CollectionFilters.vue';
import CollectionPagination from '@/components/CollectionPagination.vue';
import QueryState from '@/components/QueryState.vue';
import { useCollectionFilters } from '@/composables/useCollectionFilters';
import { ROUTE_LAND_REQUEST } from '@/views/land-request';
import { MESSAGES, TRANSLATION_KEY } from './i18n';

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

const { filters, hasActiveFilters, apiQuery, update, reset } = useCollectionFilters();

// The collection also returns the user's own drafts: this screen is the public listing.
// No live updates here: the API only publishes area proposals on Mercure.
const { data, isPending, isError, isPlaceholderData, refetch } = useGetAreaRequests(
  () => ({ ...apiQuery.value, place: AREA_REQUEST_STATE.Active }),
  // Keep the current page on screen while the next one, or a new search, loads.
  { placeholderData: keepPreviousData },
);

const requests = computed(() => data.value?.member ?? []);
const totalItems = computed(() => data.value?.totalItems ?? 0);

async function goToPage(page: number) {
  await update({ page });
  window.scrollTo({ top: 0 });
}
</script>
