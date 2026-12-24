<template>
  <section class="flex flex-col gap-6">
    <header class="flex items-center gap-3">
      <img
        src="/icons/myko.svg"
        alt=""
        class="size-12"
      />
      <div>
        <h1 class="font-lexend text-2xl font-bold">{{ t('title') }}</h1>
        <p class="text-sm text-on-surface/70">{{ t('tagline') }}</p>
      </div>
    </header>

    <div
      v-if="hasNoZone"
      class="flex flex-col items-center gap-4 text-center"
    >
      <p class="max-w-xs text-on-surface/70">{{ t('first_zone_hint') }}</p>
      <RouterLink :to="{ name: ROUTE_NAME.ZoneNew }">
        <Button :label="t('first_zone_action')" />
      </RouterLink>
    </div>

    <template v-else-if="hasZone">
      <div class="grid grid-cols-2 gap-2">
        <RouterLink
          :to="{ name: ROUTE_NAME.Scan }"
          class="col-span-2"
        >
          <Button
            class="w-full"
            :label="t('scan')"
          />
        </RouterLink>
        <RouterLink :to="{ name: ROUTE_NAME.LogNew }">
          <Button
            variant="outline"
            class="w-full"
            :label="t('new_log')"
          />
        </RouterLink>
        <RouterLink :to="{ name: ROUTE_NAME.LogNewBatch }">
          <Button
            variant="outline"
            class="w-full"
            :label="t('new_batch')"
          />
        </RouterLink>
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
        <Skeleton class="h-24" />
        <Skeleton class="h-16" />
        <Skeleton class="h-32" />
      </div>
      <template v-else>
        <div class="grid grid-cols-2 gap-2">
          <RouterLink
            v-for="state in Object.values(MUSHROOM_LOG_STATE)"
            :key="state"
            :to="{ name: ROUTE_NAME.Logs, query: { state } }"
            class="flex flex-col rounded-xl bg-surface-container px-4 py-3"
          >
            <span class="font-lexend text-2xl font-bold">{{ countLogs(state) }}</span>
            <span class="text-sm text-on-surface/70">{{ mushroomLogStateLabel(state) }}</span>
          </RouterLink>
        </div>

        <RouterLink
          :to="{ name: ROUTE_NAME.Stats }"
          class="flex flex-col rounded-xl bg-surface-container px-4 py-3"
        >
          <span class="text-sm text-on-surface/70">{{ t('season_total') }}</span>
          <span class="font-lexend text-2xl font-bold">
            {{ formatHarvestWeight(seasonGrams, locale) }}
          </span>
        </RouterLink>

        <section class="flex flex-col gap-2">
          <h2 class="font-lexend text-lg font-bold">{{ t('recent_harvests') }}</h2>
          <p
            v-if="harvests.data.value?.member.length === 0"
            class="text-on-surface/70"
          >
            {{ t('no_harvest') }}
          </p>
          <ul
            v-else
            class="flex flex-col divide-y divide-current/10 rounded-xl bg-surface-container"
          >
            <li
              v-for="harvest in harvests.data.value?.member"
              :key="harvest.uuid"
            >
              <RouterLink
                :to="{ name: ROUTE_NAME.LogDetail, params: { uuid: harvest.mushroomLog } }"
                class="flex min-h-14 items-center justify-between gap-3 px-4 py-2"
              >
                <span class="flex min-w-0 flex-col">
                  <span class="truncate font-medium">{{ logLabel(harvest.mushroomLog) }}</span>
                  <span class="text-sm text-on-surface/70">{{
                    shortDate(harvest.harvestedAt && fromDayInputValue(harvest.harvestedAt))
                  }}</span>
                </span>
                <span class="shrink-0 font-medium">
                  {{ formatHarvestWeight(harvest.weightGrams ?? 0, locale) }}
                </span>
              </RouterLink>
            </li>
          </ul>
        </section>

        <section class="flex flex-col gap-2">
          <h2 class="font-lexend text-lg font-bold">{{ t('recent_journal') }}</h2>
          <p
            v-if="journal.data.value?.member.length === 0"
            class="text-on-surface/70"
          >
            {{ t('no_journal') }}
          </p>
          <ul
            v-else
            class="flex flex-col divide-y divide-current/10 rounded-xl bg-surface-container"
          >
            <li
              v-for="entry in journal.data.value?.member"
              :key="entry.uuid"
            >
              <RouterLink
                :to="{ name: ROUTE_NAME.LogDetail, params: { uuid: entry.mushroomLog } }"
                class="flex min-h-14 items-center gap-3 px-4 py-2"
              >
                <JournalEntryKindIcon
                  :kind="entry.kind"
                  class="size-5 shrink-0 text-on-surface/70"
                />
                <span class="flex min-w-0 flex-col">
                  <span class="truncate">
                    <span class="font-medium">{{ logLabel(entry.mushroomLog) }}</span>
                    · {{ journalEntryKindLabel(entry.kind) }}
                  </span>
                  <span
                    v-if="entry.text"
                    class="truncate text-sm text-on-surface/70"
                  >
                    {{ entry.text }}
                  </span>
                  <span class="text-sm text-on-surface/70">{{ shortDate(entry.occurredAt) }}</span>
                </span>
              </RouterLink>
            </li>
          </ul>
        </section>
      </template>
    </template>
  </section>
</template>

<script lang="ts" setup>
import { computed } from 'vue';

import { useTitle } from '@vueuse/core';

import { HARVEST_STAT_GROUP_BY } from '@lychen/vue-business-myko-core/harvest-stat/immutable/harvestStatGroupBy';
import {
  JOURNAL_ENTRY_KIND,
  type JournalEntryKind,
} from '@lychen/vue-business-myko-core/journal-entry/immutable/journalEntryKind';
import {
  MUSHROOM_LOG_STATE,
  type MushroomLogState,
} from '@lychen/vue-business-myko-core/mushroom-log/immutable/mushroomLogState';
import { TITLE_TEMPLATE } from '@lychen/typescript-myko/constants/App';
import { fromDayInputValue } from '@lychen/typescript-myko/form/dayInput';
import { formatHarvestWeight } from '@lychen/typescript-myko/harvest/formatHarvestWeight';
import {
  HARVEST_PERIOD,
  getHarvestPeriodRange,
} from '@lychen/typescript-myko/harvest/harvestPeriod';
import { Button } from '@lychen/vue-components-core/button';
import { Skeleton } from '@lychen/vue-components-core/skeleton';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import JournalEntryKindIcon from '@lychen/vue-business-myko-core/journal-entry/components/kind-icon/JournalEntryKindIcon.vue';
import { useMushroomLabels } from '@lychen/vue-business-myko-core/mushroom-log/i18n/useMushroomLabels';
import { useGetHarvestStats } from '@lychen/vue-business-myko-api/endpoints/harvest-stat/get-harvest-stats';
import { useGetHarvests } from '@lychen/vue-business-myko-api/endpoints/harvest/get-harvests';
import { useGetJournalEntries } from '@lychen/vue-business-myko-api/endpoints/journal-entry/get-journal-entries';
import { useGetMushroomLogs } from '@lychen/vue-business-myko-api/endpoints/mushroom-log/get-mushroom-logs';
import { useGetZones } from '@lychen/vue-business-myko-api/endpoints/zone/get-zones';

import { ROUTE_NAME } from '@/router/routeNames';

import { MESSAGES, TRANSLATION_KEY } from './i18n';

const { t, d, locale } = useI18nExtended({
  messages: MESSAGES,
  rootKey: TRANSLATION_KEY,
  prefixed: true,
});
const { mushroomLogStateLabel, journalEntryKindLabel } = useMushroomLabels();

useTitle(() => t('page_title'), { titleTemplate: TITLE_TEMPLATE });

// A first launch is a person with no zone: one is enough to know. The answer kept from before is
// not trusted for that until it is fetched again: after the first zone is created, it still says
// there is none.
const zones = useGetZones({ itemsPerPage: 1 });
const hasNoZone = computed(
  () => zones.isFetchedAfterMount.value && zones.data.value?.member.length === 0,
);
// The dashboard shows once a zone is known (the answer of an earlier visit will do, so that a
// return to the home is not blank), or if the zones fail: the dashboard then says what fails.
// Until then only the header is there, and a first launch never sees the dashboard.
const hasZone = computed(() => zones.isError.value || (zones.data.value?.member.length ?? 0) > 0);

// Every log in one page, as the list does: a person has a few dozen. They give the counts by
// state, and the label of the logs the harvests and journal entries name by uuid only.
const logs = useGetMushroomLogs({ pagination: false });

function countLogs(state: MushroomLogState): number {
  return logs.data.value?.member.filter((log) => log.state === state).length ?? 0;
}

function shortDate(value: Date | string | null | undefined): string {
  return value ? d(new Date(value), 'short') : '';
}

function logLabel(uuid?: string | null): string {
  return logs.data.value?.member.find((log) => log.uuid === uuid)?.label ?? '';
}

// The season's harvests added up, by zone: the fewest groups.
const seasonStats = useGetHarvestStats(() => ({
  groupBy: HARVEST_STAT_GROUP_BY.Zone,
  ...getHarvestPeriodRange(HARVEST_PERIOD.Season, new Date()),
}));
const seasonGrams = computed(() =>
  (seasonStats.data.value?.member ?? []).reduce((sum, group) => sum + (group.totalGrams ?? 0), 0),
);

const harvests = useGetHarvests({ itemsPerPage: 5 });

// The state changes are left out of the journal: the API writes one for every transition, and the
// home is about what was done by hand.
const SHOWN_KINDS: JournalEntryKind[] = Object.values(JOURNAL_ENTRY_KIND).filter(
  (kind) => kind !== JOURNAL_ENTRY_KIND.StateChange,
);
const journal = useGetJournalEntries({ 'kind[]': SHOWN_KINDS, itemsPerPage: 5 });

const queries = [logs, seasonStats, harvests, journal];
const loadFailed = computed(() =>
  queries.some((query) => query.isError.value && !query.data.value),
);
const loading = computed(() => queries.some((query) => !query.data.value));
</script>
