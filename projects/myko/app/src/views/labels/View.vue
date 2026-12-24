<template>
  <section class="flex flex-col gap-4">
    <!-- Only the sheets print: the controls, like the app's navigation, stay on the screen. -->
    <div class="flex flex-col gap-4 print:hidden">
      <h1 class="font-lexend text-2xl font-bold">{{ t('title') }}</h1>

      <div class="flex flex-col gap-1.5">
        <Label for="labels-zone">{{ t('zone') }}</Label>
        <Select
          :model-value="query.zone"
          @update:model-value="(value) => setZone(String(value))"
        >
          <SelectTrigger
            id="labels-zone"
            class="w-full"
          >
            <SelectValue :placeholder="t('zone_placeholder')" />
          </SelectTrigger>
          <SelectContent>
            <SelectItem
              v-for="zone in zoneOptions"
              :key="zone.uuid"
              :value="zone.uuid"
            >
              {{ zone.name }}
            </SelectItem>
          </SelectContent>
        </Select>
      </div>

      <div class="flex flex-col gap-1.5">
        <Label for="labels-size">{{ t('size') }}</Label>
        <Select
          :model-value="query.size"
          @update:model-value="(value) => setSize(String(value))"
        >
          <SelectTrigger
            id="labels-size"
            class="w-full"
          >
            <SelectValue />
          </SelectTrigger>
          <SelectContent>
            <SelectItem
              v-for="size in sizes"
              :key="size.value"
              :value="size.value"
            >
              {{ size.label }}
            </SelectItem>
          </SelectContent>
        </Select>
      </div>

      <div
        v-if="page.kind === 'ready'"
        class="flex items-center justify-between gap-3"
      >
        <span class="text-on-surface/70">
          {{ t('count', { count: page.logs.length }, page.logs.length) }}
        </span>
        <Button
          :label="t('print')"
          @click="print"
        />
      </div>
    </div>

    <p
      v-if="page.kind === 'no_origin'"
      role="alert"
      class="text-negative print:hidden"
    >
      {{ t('no_origin') }}
    </p>
    <p
      v-else-if="loadFailed"
      role="alert"
      class="text-negative print:hidden"
    >
      {{ t('load_error') }}
    </p>
    <p
      v-else-if="page.kind === 'choose'"
      class="text-on-surface/70 print:hidden"
    >
      {{ t('choose') }}
    </p>
    <Skeleton
      v-else-if="loading"
      class="h-64 print:hidden"
    />
    <p
      v-else-if="page.kind === 'empty'"
      class="text-on-surface/70 print:hidden"
    >
      {{ t('empty') }}
    </p>
    <!-- An A4 sheet is wider than a phone: it scrolls on the screen, and prints whole. -->
    <div
      v-else-if="page.kind === 'ready'"
      class="overflow-x-auto print:overflow-visible"
    >
      <div class="mx-auto w-fit print:mx-0">
        <MushroomLogLabelSheets
          :logs="page.logs"
          :size="query.size"
          :app-origin="page.origin"
          :qr-title="(label) => t('qr_title', { label })"
          :sheet-title="(pageNumber, pageCount) => t('sheet_title', { pageNumber, pageCount })"
        />
      </div>
    </div>
  </section>
</template>

<script lang="ts" setup>
import { computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';

import { useStyleTag, useTitle } from '@vueuse/core';

import { TITLE_TEMPLATE } from '@lychen/typescript-myko/constants/App';
import {
  LABEL_SHEET_SIZE,
  labelSheetLayout,
} from '@lychen/typescript-myko/labels/labelSheetLayout';
import { Button } from '@lychen/vue-components-core/button';
import { Label } from '@lychen/vue-components-core/label';
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@lychen/vue-components-core/select';
import { Skeleton } from '@lychen/vue-components-core/skeleton';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import MushroomLogLabelSheets from '@lychen/vue-business-myko-core/mushroom-log/components/label-sheets/MushroomLogLabelSheets.vue';
import { useGetMushroomLogs } from '@lychen/vue-business-myko-api/endpoints/mushroom-log/get-mushroom-logs';
import { useGetZones } from '@lychen/vue-business-myko-api/endpoints/zone/get-zones';

import { getMushroomLogQrOrigin } from '@/config/mushroomLogQrOrigin';

import { MESSAGES, TRANSLATION_KEY } from './i18n';
import { hasLabelsTarget, labelsPageState, readLabelsQuery } from './labelsPage';

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

useTitle(() => t('title'), { titleTemplate: TITLE_TEMPLATE });

// The sheets carry their own margin: the page has none of the browser's. Only while this screen is
// open (the style is removed with it), the rest of the app prints with the usual margins.
useStyleTag('@page { size: A4 portrait; margin: 0; }');

const route = useRoute();
const router = useRouter();

// What to print lives in the URL: the list sends the picked logs here (`?logs=`), and a refresh
// or a link gives the same sheets.
const query = computed(() => readLabelsQuery(route.query));

function setZone(zone: string) {
  router.replace({ query: { zone, size: query.value.size } });
}

function setSize(size: string) {
  router.replace({ query: { ...route.query, size } });
}

const sizes = computed(() =>
  Object.values(LABEL_SHEET_SIZE).map((size) => ({
    value: size,
    label: t(`size_${size}`, { count: labelSheetLayout(size).labelsPerSheet }),
  })),
);

// Not read again once loaded: the origin is the deployment's, not the screen's.
const origin = getMushroomLogQrOrigin();

// Every log of the zone, or every log to pick from: a person has a few dozen, asked whole.
// Nothing is asked before there is something to print, nor without an origin to print.
const logs = useGetMushroomLogs(() => ({ zone: query.value.zone, pagination: false }), {
  enabled: computed(() => origin !== undefined && hasLabelsTarget(query.value)),
});
const zones = useGetZones({ pagination: false });
const zoneOptions = computed(() =>
  [...(zones.data.value?.member ?? [])].sort((first, second) =>
    (first.name ?? '').localeCompare(second.name ?? ''),
  ),
);

const loadFailed = computed(() => logs.isError.value && !logs.data.value);
const loading = computed(() => logs.isPending.value && logs.fetchStatus.value !== 'idle');

const page = computed(() =>
  labelsPageState(
    origin,
    query.value,
    (logs.data.value?.member ?? []).map((log) => ({ uuid: log.uuid, label: log.label ?? '' })),
  ),
);

function print() {
  window.print();
}
</script>
