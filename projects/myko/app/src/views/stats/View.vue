<template>
  <section class="flex flex-col gap-4">
    <h1 class="font-lexend text-2xl font-bold">{{ t('title') }}</h1>

    <div class="grid grid-cols-2 gap-3">
      <div class="flex min-w-0 flex-col gap-1.5">
        <Label for="stats-group-by">{{ t('group_by') }}</Label>
        <Select
          :model-value="filters.groupBy"
          @update:model-value="(value) => setQuery('groupBy', String(value))"
        >
          <SelectTrigger
            id="stats-group-by"
            class="w-full"
          >
            <SelectValue />
          </SelectTrigger>
          <SelectContent>
            <SelectItem
              v-for="groupBy in Object.values(HARVEST_STAT_GROUP_BY)"
              :key="groupBy"
              :value="groupBy"
            >
              {{ harvestStatGroupByLabel(groupBy) }}
            </SelectItem>
          </SelectContent>
        </Select>
      </div>
      <div class="flex min-w-0 flex-col gap-1.5">
        <Label for="stats-period">{{ t('period') }}</Label>
        <Select
          :model-value="filters.period"
          @update:model-value="(value) => setQuery('period', String(value))"
        >
          <SelectTrigger
            id="stats-period"
            class="w-full"
          >
            <SelectValue />
          </SelectTrigger>
          <SelectContent>
            <SelectItem
              v-for="period in Object.values(HARVEST_PERIOD)"
              :key="period"
              :value="period"
            >
              {{ harvestPeriodLabel(period) }}
            </SelectItem>
          </SelectContent>
        </Select>
      </div>
    </div>

    <div
      v-if="filters.period === HARVEST_PERIOD.Custom"
      class="grid grid-cols-2 gap-3"
    >
      <div class="flex min-w-0 flex-col gap-1.5">
        <Label for="stats-from">{{ t('from') }}</Label>
        <Input
          id="stats-from"
          type="date"
          :max="filters.to"
          :model-value="filters.from ?? ''"
          @update:model-value="(value) => setQuery('from', String(value))"
        />
      </div>
      <div class="flex min-w-0 flex-col gap-1.5">
        <Label for="stats-to">{{ t('to') }}</Label>
        <Input
          id="stats-to"
          type="date"
          :min="filters.from"
          :model-value="filters.to ?? ''"
          @update:model-value="(value) => setQuery('to', String(value))"
        />
      </div>
    </div>

    <p
      v-if="stats.isError.value"
      role="alert"
      class="text-negative"
    >
      {{ t('load_error') }}
    </p>
    <div
      v-else-if="!stats.data.value"
      class="flex flex-col gap-3"
    >
      <Skeleton class="h-6" />
      <Skeleton class="h-16" />
      <Skeleton class="h-16" />
      <Skeleton class="h-16" />
    </div>
    <p
      v-else-if="stats.data.value.member.length === 0"
      class="text-on-surface/70"
    >
      {{ t('empty') }}
    </p>
    <template v-else>
      <p class="font-medium">
        {{ t('total', { weight: formatHarvestWeight(total.grams, locale) }) }}
        <span class="font-normal text-on-surface/70">
          · {{ t('harvest_count', { count: total.harvests }, total.harvests) }}
        </span>
      </p>
      <ul class="flex flex-col divide-y divide-current/10 rounded-xl bg-surface-container">
        <li
          v-for="(row, index) in rows"
          :key="row.key ?? index"
          class="flex flex-col gap-2 px-4 py-3"
        >
          <div class="flex items-baseline justify-between gap-3">
            <span class="min-w-0 truncate font-medium">{{ row.label }}</span>
            <span class="shrink-0 font-medium">{{
              formatHarvestWeight(row.totalGrams, locale)
            }}</span>
          </div>
          <Progress
            :model-value="row.percent"
            class="h-2 bg-on-surface/10"
            aria-hidden="true"
          />
          <span class="text-sm text-on-surface/70">
            {{ t('harvest_count', { count: row.harvestCount }, row.harvestCount) }}
          </span>
        </li>
      </ul>
    </template>
  </section>
</template>

<script lang="ts" setup>
import { computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';

import { useTitle } from '@vueuse/core';

import { HARVEST_STAT_GROUP_BY } from '@lychen/vue-business-myko-core/harvest-stat/immutable/harvestStatGroupBy';
import { TITLE_TEMPLATE } from '@lychen/typescript-myko/constants/App';
import { formatHarvestWeight } from '@lychen/typescript-myko/harvest/formatHarvestWeight';
import {
  HARVEST_PERIOD,
  getHarvestPeriodRange,
} from '@lychen/typescript-myko/harvest/harvestPeriod';
import { Label } from '@lychen/vue-components-core/label';
import { Input } from '@lychen/vue-components-core/input';
import { Progress } from '@lychen/vue-components-core/progress';
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@lychen/vue-components-core/select';
import { Skeleton } from '@lychen/vue-components-core/skeleton';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useHarvestStatLabels } from '@lychen/vue-business-myko-core/harvest-stat/i18n/useHarvestStatLabels';
import { useSpeciesLabels } from '@lychen/vue-business-myko-core/species/i18n/useSpeciesLabels';
import { useGetHarvestStats } from '@lychen/vue-business-myko-api/endpoints/harvest-stat/get-harvest-stats';

import { formatMonth } from './formatMonth';
import { readStatsFilters } from './filters';
import { MESSAGES, TRANSLATION_KEY } from './i18n';

const { t, locale } = useI18nExtended({
  messages: MESSAGES,
  rootKey: TRANSLATION_KEY,
  prefixed: true,
});
const { harvestStatGroupByLabel, harvestPeriodLabel } = useHarvestStatLabels();
const { fungusSpeciesLabel, woodSpeciesLabel } = useSpeciesLabels();

useTitle(() => t('title'), { titleTemplate: TITLE_TEMPLATE });

const route = useRoute();
const router = useRouter();

// The grouping and the period live in the URL: a refresh, the back button or a shared link give
// the same statistics. The URL is only ever read through readStatsFilters, which checks it.
const filters = computed(() => readStatsFilters(route.query));

function setQuery(key: 'groupBy' | 'period' | 'from' | 'to', value: string) {
  router.replace({ query: { ...route.query, [key]: value || undefined } });
}

// One group per log at most, so a single request gives everything. There is no previous list kept
// on screen while another grouping loads: its labels would be read with the wrong grouping.
const stats = useGetHarvestStats(() => ({
  groupBy: filters.value.groupBy,
  ...getHarvestPeriodRange(filters.value.period, new Date(), filters.value),
}));

// What the API calls a group: a species is its code (translated here), a month is `2026-03`, and
// the harvests of logs with no strain or no wood have no name at all.
function groupLabel(label: string | null | undefined): string {
  if (!label) {
    return t('unknown');
  }

  switch (filters.value.groupBy) {
    case HARVEST_STAT_GROUP_BY.FungusSpecies:
      return fungusSpeciesLabel({ code: label });
    case HARVEST_STAT_GROUP_BY.WoodSpecies:
      return woodSpeciesLabel({ code: label });
    case HARVEST_STAT_GROUP_BY.Month:
      return formatMonth(label, locale.value);
    default:
      return label;
  }
}

// The API sorts them: the heaviest first, the months in calendar order.
const rows = computed(() => {
  const groups = (stats.data.value?.member ?? []).map((group) => ({
    ...group,
    totalGrams: group.totalGrams ?? 0,
    harvestCount: group.harvestCount ?? 0,
  }));
  const heaviest = Math.max(...groups.map((group) => group.totalGrams));

  return groups.map((group) => ({
    ...group,
    label: groupLabel(group.label),
    // The bars are relative to the heaviest group.
    percent: (group.totalGrams / heaviest) * 100,
  }));
});

const total = computed(() => ({
  grams: rows.value.reduce((sum, row) => sum + row.totalGrams, 0),
  harvests: rows.value.reduce((sum, row) => sum + row.harvestCount, 0),
}));
</script>
