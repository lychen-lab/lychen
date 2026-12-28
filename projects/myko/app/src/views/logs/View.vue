<template>
  <section class="flex flex-col gap-4">
    <div class="flex items-center justify-between gap-2">
      <h1 class="font-lexend text-2xl font-bold">{{ t('title') }}</h1>
      <div class="flex gap-2">
        <RouterLink :to="{ name: ROUTE_NAME.LogNewBatch }">
          <Button
            variant="outline"
            size="sm"
            :label="t('new_batch')"
          />
        </RouterLink>
        <RouterLink :to="{ name: ROUTE_NAME.LogNew }">
          <Button
            size="sm"
            :label="t('new')"
          />
        </RouterLink>
      </div>
    </div>

    <div class="flex gap-2">
      <Input
        v-model="search"
        type="search"
        class="min-w-0 flex-1"
        :placeholder="t('search')"
        :aria-label="t('search')"
      />
      <LogsFilterSheet
        :filters="filters"
        :zones="zoneOptions"
        :wood-species="woodSpeciesOptions"
        :fungus-species="fungusSpeciesOptions"
        @change="setFilter"
        @reset="resetFilters"
      />
    </div>

    <p
      v-if="loadFailed"
      role="alert"
      class="text-negative"
    >
      {{ t('load_error') }}
    </p>
    <div
      v-else-if="loading"
      class="flex flex-col gap-3"
    >
      <Skeleton class="h-16" />
      <Skeleton class="h-16" />
      <Skeleton class="h-16" />
    </div>
    <template v-else>
      <!-- Sticky: with a long list, the selection stays at hand. -->
      <div class="sticky top-0 z-10 -mx-4 flex flex-col gap-2 bg-surface px-4 py-2 text-sm">
        <div class="flex items-center justify-between gap-3">
          <template v-if="selecting">
            <label class="flex min-h-11 items-center gap-3">
              <Checkbox
                :model-value="allSelected ? true : someSelected ? 'indeterminate' : false"
                :aria-label="t('select_all')"
                :disabled="rows.length === 0"
                @update:model-value="toggleAll"
              />
              {{ t('selected', { count: selectedUuids.length }, selectedUuids.length) }}
            </label>
            <Button
              variant="ghost"
              size="sm"
              :label="t('cancel')"
              @click="stopSelecting"
            />
          </template>
          <template v-else>
            <span class="text-on-surface/70">{{
              t('count', { count: rows.length }, rows.length)
            }}</span>
            <Button
              variant="ghost"
              size="sm"
              :label="t('select')"
              :disabled="rows.length === 0"
              @click="selecting = true"
            />
          </template>
        </div>
        <LogsBulkActions
          v-if="selecting"
          :logs="selectedRows"
          @done="stopSelecting"
        />
      </div>

      <p
        v-if="rows.length === 0"
        class="text-on-surface/70"
      >
        {{ Object.keys(filters).length > 0 ? t('empty_filtered') : t('empty') }}
      </p>
      <ul
        v-else
        class="flex flex-col divide-y divide-current/10 rounded-xl bg-surface-container"
      >
        <li
          v-for="row in rows"
          :key="row.uuid"
          class="flex items-center"
        >
          <Checkbox
            v-if="selecting"
            class="ml-4"
            :model-value="isSelected(row.uuid)"
            :aria-label="row.label"
            @update:model-value="toggle(row.uuid)"
          />
          <RouterLink
            :to="{ name: ROUTE_NAME.LogDetail, params: { uuid: row.uuid } }"
            class="flex min-h-16 min-w-0 flex-1 flex-col justify-center gap-0.5 px-4 py-2"
            @click.capture="onRowClick($event, row.uuid)"
          >
            <span class="flex items-center justify-between gap-2">
              <span class="font-medium">{{ row.label }}</span>
              <MushroomLogStateBadge :state="row.state" />
            </span>
            <span class="truncate text-sm text-on-surface/70">{{ row.details }}</span>
            <span
              v-if="row.harvested"
              class="text-sm text-on-surface/70"
            >
              {{ row.harvested }}
            </span>
          </RouterLink>
        </li>
      </ul>
    </template>
  </section>
</template>

<script lang="ts" setup>
import { computed, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';

import { keepPreviousData } from '@tanstack/vue-query';
import { useTitle, watchDebounced } from '@vueuse/core';

import { TITLE_TEMPLATE } from '@lychen/typescript-myko/constants/App';
import { Button } from '@lychen/vue-components-core/button';
import { Checkbox } from '@lychen/vue-components-core/checkbox';
import { Input } from '@lychen/vue-components-core/input';
import { Skeleton } from '@lychen/vue-components-core/skeleton';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import MushroomLogStateBadge from '@lychen/vue-business-myko-core/mushroom-log/components/state/MushroomLogStateBadge.vue';
import { useItemSelection } from '@lychen/vue-business-myko-core/common/composables/use-item-selection/useItemSelection';
import { useSpeciesLabels } from '@lychen/vue-business-myko-core/species/i18n/useSpeciesLabels';
import { useGetFungusSpecies } from '@lychen/vue-business-myko-api/endpoints/fungus-species/get-fungus-species';
import { useGetMushroomLogs } from '@lychen/vue-business-myko-api/endpoints/mushroom-log/get-mushroom-logs';
import { useGetStrains } from '@lychen/vue-business-myko-api/endpoints/strain/get-strains';
import { useGetWoodSpecies } from '@lychen/vue-business-myko-api/endpoints/wood-species/get-wood-species';
import { useGetZones } from '@lychen/vue-business-myko-api/endpoints/zone/get-zones';

import { ROUTE_NAME } from '@/router/routeNames';

import { readLogFilters, type LogFilterKey } from './filters';
import { MESSAGES, TRANSLATION_KEY } from './i18n';
import LogsBulkActions from './LogsBulkActions.vue';
import LogsFilterSheet from './LogsFilterSheet.vue';

const { t, n } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });
const { fungusSpeciesLabel, woodSpeciesLabel } = useSpeciesLabels();

useTitle(() => t('title'), { titleTemplate: TITLE_TEMPLATE });

const route = useRoute();
const router = useRouter();

// The filters live in the URL: a refresh, the back button or a shared link give the same list.
const filters = computed(() => readLogFilters(route.query));

function setFilter(key: LogFilterKey, value: string | undefined) {
  router.replace({ query: { ...filters.value, [key]: value || undefined } });
}

function resetFilters() {
  router.replace({ query: { label: filters.value.label } });
}

// Typing searches a moment after the last key, and the field follows the URL (a link to the list
// without filters empties it).
const search = ref(filters.value.label ?? '');
watchDebounced(search, (value) => setFilter('label', value.trim()), { debounce: 300 });
watch(
  () => filters.value.label,
  (label) => {
    // Not when it is what was typed: the URL holds it trimmed, and a trailing space comes before
    // the next word.
    if ((label ?? '') !== search.value.trim()) {
      search.value = label ?? '';
    }
  },
);

// Every log in one page: a person has a few dozen. A log only gives the uuids of its zone, wood
// and strain, and a strain the uuid of its species: the names come from their own lists, which
// are short and asked whole. The previous list stays on screen while a filter loads.
const logs = useGetMushroomLogs(() => ({ ...filters.value, pagination: false }), {
  placeholderData: keepPreviousData,
});
const zones = useGetZones({ pagination: false });
const woodSpecies = useGetWoodSpecies({ pagination: false });
const strains = useGetStrains({ pagination: false });
const fungusSpecies = useGetFungusSpecies({ pagination: false });

const references = [zones, woodSpecies, strains, fungusSpecies];
const loadFailed = computed(() =>
  [logs, ...references].some((query) => query.isError.value && !query.data.value),
);
const loading = computed(() => [logs, ...references].some((query) => !query.data.value));

function toOptions<Item extends { uuid: string }>(
  items: Item[] | undefined,
  label: (item: Item) => string,
) {
  return (items ?? [])
    .map((item) => ({ value: item.uuid, label: label(item) }))
    .sort((first, second) => first.label.localeCompare(second.label));
}

const zoneOptions = computed(() => toOptions(zones.data.value?.member, (zone) => zone.name ?? ''));
const woodSpeciesOptions = computed(() =>
  toOptions(woodSpecies.data.value?.member, woodSpeciesLabel),
);
const fungusSpeciesOptions = computed(() =>
  toOptions(fungusSpecies.data.value?.member, fungusSpeciesLabel),
);

const rows = computed(() =>
  (logs.data.value?.member ?? []).map((log) => {
    const zone = zones.data.value?.member.find((item) => item.uuid === log.zone);
    const wood = woodSpecies.data.value?.member.find((item) => item.uuid === log.woodSpecies);
    const strain = strains.data.value?.member.find((item) => item.uuid === log.strain);
    const fungus = fungusSpecies.data.value?.member.find(
      (item) => item.uuid === strain?.fungusSpecies,
    );

    return {
      uuid: log.uuid,
      label: log.label ?? '',
      state: log.state,
      // "Zone nord · Chêne · Shiitake M3782": where, the wood, then the species and its strain.
      details: [
        zone?.name,
        wood && woodSpeciesLabel(wood),
        strain && [fungusSpeciesLabel(fungus), strain.name].filter(Boolean).join(' '),
      ]
        .filter(Boolean)
        .join(' · '),
      harvested: log.totalHarvestedGrams
        ? t('harvested', { weight: n(log.totalHarvestedGrams) })
        : '',
    };
  }),
);

// What a bulk entry or the labels will apply to (M26): the logs the list shows now.
const { selectedUuids, allSelected, someSelected, isSelected, toggle, toggleAll, clear } =
  useItemSelection(() => rows.value.map((row) => row.uuid));
const selecting = ref(false);
const selectedRows = computed(() =>
  rows.value.filter((row) => selectedUuids.value.includes(row.uuid)),
);

function stopSelecting() {
  selecting.value = false;
  clear();
}

// While selecting, a row selects instead of opening the log. Captured: the link navigates on a
// plain click, before a bubbling handler could cancel it.
function onRowClick(event: MouseEvent, uuid: string) {
  if (selecting.value) {
    event.preventDefault();
    toggle(uuid);
  }
}
</script>
