<template>
  <section class="flex flex-col gap-6">
    <div
      v-if="loadFailed"
      class="flex flex-col items-start gap-3"
    >
      <h1 class="font-lexend text-2xl font-bold">{{ t('title') }}</h1>
      <p
        role="alert"
        class="text-negative"
      >
        {{ t('load_error') }}
      </p>
      <RouterLink
        :to="{ name: ROUTE_NAME.Logs }"
        class="inline-flex min-h-11 items-center underline"
      >
        {{ t('back') }}
      </RouterLink>
    </div>
    <div
      v-else-if="!log.data.value || header === undefined"
      class="flex flex-col gap-3"
    >
      <Skeleton class="h-16" />
      <Skeleton class="h-24" />
      <Skeleton class="h-64" />
    </div>
    <template v-else>
      <header class="flex flex-col gap-1">
        <div class="flex items-center justify-between gap-3">
          <div class="flex min-w-0 items-center gap-2">
            <h1 class="truncate font-lexend text-2xl font-bold">{{ log.data.value.label }}</h1>
            <MushroomLogStateBadge :state="log.data.value.state" />
          </div>
          <RouterLink :to="{ name: ROUTE_NAME.LogEdit, params: { uuid: log.data.value.uuid } }">
            <Button
              variant="outline"
              size="sm"
              :label="t('edit')"
            />
          </RouterLink>
        </div>
        <p
          v-if="header"
          class="text-on-surface/70"
        >
          {{ header }}
        </p>
      </header>

      <LogActions :log="log.data.value" />

      <dl class="grid grid-cols-2 gap-3">
        <div class="flex flex-col rounded-xl bg-surface-container px-4 py-3">
          <dt class="text-sm text-on-surface/70">{{ t('total_harvested') }}</dt>
          <dd class="font-lexend text-xl font-bold">
            {{ formatHarvestWeight(log.data.value.totalHarvestedGrams ?? 0, locale) }}
          </dd>
        </div>
        <div class="flex flex-col rounded-xl bg-surface-container px-4 py-3">
          <dt class="text-sm text-on-surface/70">{{ t('harvest_count') }}</dt>
          <dd class="font-lexend text-xl font-bold">{{ n(log.data.value.harvestCount ?? 0) }}</dd>
        </div>
      </dl>

      <dl
        v-if="infos.length > 0"
        class="flex flex-col divide-y divide-current/10 rounded-xl bg-surface-container"
      >
        <div
          v-for="info in infos"
          :key="info.label"
          class="flex justify-between gap-4 px-4 py-3"
        >
          <dt class="shrink-0 text-on-surface/70">{{ info.label }}</dt>
          <dd class="min-w-0 text-right wrap-break-word whitespace-pre-line">{{ info.value }}</dd>
        </div>
      </dl>

      <!-- Paper is white and ink is black, whatever the theme: a scanner reads it so. -->
      <MushroomLogQrCode
        v-if="qrOrigin"
        class="size-40 self-center rounded-lg bg-white text-black"
        :app-origin="qrOrigin"
        :log-uuid="log.data.value.uuid"
        :title="t('qr_title', { label: log.data.value.label })"
      />

      <section class="flex flex-col gap-3">
        <h2 class="font-lexend text-lg font-bold">{{ t('timeline') }}</h2>
        <p
          v-if="timeline.isError.value"
          role="alert"
          class="text-negative"
        >
          {{ t('timeline_error') }}
        </p>
        <div
          v-else-if="!timeline.data.value"
          class="flex flex-col gap-3"
        >
          <Skeleton class="h-16" />
          <Skeleton class="h-16" />
        </div>
        <p
          v-else-if="timeline.data.value.length === 0"
          class="text-on-surface/70"
        >
          {{ t('timeline_empty') }}
        </p>
        <LogTimeline
          v-else
          :items="timeline.data.value"
        />
      </section>
    </template>
  </section>
</template>

<script lang="ts" setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router';

import { useTitle } from '@vueuse/core';

import { TITLE_TEMPLATE } from '@lychen/typescript-myko/constants/App';
import { fromDayInputValue } from '@lychen/typescript-myko/form/dayInput';
import { formatHarvestWeight } from '@lychen/typescript-myko/harvest/formatHarvestWeight';
import { Button } from '@lychen/vue-components-core/button';
import { Skeleton } from '@lychen/vue-components-core/skeleton';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import MushroomLogQrCode from '@lychen/vue-business-myko-core/mushroom-log/components/qr-code/MushroomLogQrCode.vue';
import MushroomLogStateBadge from '@lychen/vue-business-myko-core/mushroom-log/components/state/MushroomLogStateBadge.vue';
import { useSpeciesLabels } from '@lychen/vue-business-myko-core/species/i18n/useSpeciesLabels';
import { useMushroomLogTimeline } from '@lychen/vue-business-myko-api/composables/use-mushroom-log-timeline/useMushroomLogTimeline';
import { useGetFungusSpecies } from '@lychen/vue-business-myko-api/endpoints/fungus-species/get-fungus-species';
import { useGetMushroomLog } from '@lychen/vue-business-myko-api/endpoints/mushroom-log/get-mushroom-log';
import { useGetStrains } from '@lychen/vue-business-myko-api/endpoints/strain/get-strains';
import { useGetWoodSpecies } from '@lychen/vue-business-myko-api/endpoints/wood-species/get-wood-species';
import { useGetZones } from '@lychen/vue-business-myko-api/endpoints/zone/get-zones';

import { getMushroomLogQrOrigin } from '@/config/mushroomLogQrOrigin';
import { ROUTE_NAME } from '@/router/routeNames';

import { MESSAGES, TRANSLATION_KEY } from './i18n';
import LogActions from './LogActions.vue';
import LogTimeline from './LogTimeline.vue';

const { t, d, n, locale } = useI18nExtended({
  messages: MESSAGES,
  rootKey: TRANSLATION_KEY,
  prefixed: true,
});
const { fungusSpeciesLabel, woodSpeciesLabel } = useSpeciesLabels();

const route = useRoute();
const uuid = computed(() =>
  typeof route.params.uuid === 'string' ? route.params.uuid : undefined,
);

// No retries on the log, as on its edit screen: an unknown one (404) is not worth waiting for.
const log = useGetMushroomLog(uuid, { retry: false });
const timeline = useMushroomLogTimeline(uuid);

useTitle(() => log.data.value?.label ?? t('title'), { titleTemplate: TITLE_TEMPLATE });

// Undefined without an origin to write in it (a production build without `VITE_MYKO_APP_URL`): no
// QR code is better than one that opens nothing.
const qrOrigin = getMushroomLogQrOrigin();

// A log only gives the uuids of its zone, wood and strain, and a strain the uuid of its species:
// the names come from their own lists, short and asked whole, as on the list of logs.
const zones = useGetZones({ pagination: false });
const woodSpecies = useGetWoodSpecies({ pagination: false });
const strains = useGetStrains({ pagination: false });
const fungusSpecies = useGetFungusSpecies({ pagination: false });

const loadFailed = computed(() =>
  [log, zones, woodSpecies, strains, fungusSpecies].some(
    (query) => query.isError.value && !query.data.value,
  ),
);

// "Zone nord · Chêne · Shiitake M3782": where, the wood, then the species and its strain. Undefined
// until the lists are loaded.
const header = computed(() => {
  if (
    !log.data.value ||
    !zones.data.value ||
    !woodSpecies.data.value ||
    !strains.data.value ||
    !fungusSpecies.data.value
  ) {
    return undefined;
  }
  const { zone, woodSpecies: wood, strain: strainUuid } = log.data.value;
  const strain = strains.data.value.member.find((item) => item.uuid === strainUuid);
  const fungus = fungusSpecies.data.value.member.find(
    (item) => item.uuid === strain?.fungusSpecies,
  );

  return [
    zones.data.value.member.find((item) => item.uuid === zone)?.name,
    wood && woodSpeciesLabel(woodSpecies.data.value.member.find((item) => item.uuid === wood)),
    strain && [fungusSpeciesLabel(fungus), strain.name].filter(Boolean).join(' '),
  ]
    .filter(Boolean)
    .join(' · ');
});

// What the log's form holds besides its zone and wood, only what is filled in.
const infos = computed(() => {
  const current = log.data.value;
  if (!current) {
    return [];
  }

  const cutAt = current.cutAt ? fromDayInputValue(current.cutAt) : undefined;

  return [
    { label: t('cut_at'), value: cutAt && d(cutAt, 'short') },
    {
      label: t('diameter'),
      value: current.diameterCm && t('centimetres', { value: n(current.diameterCm) }),
    },
    {
      label: t('length'),
      value: current.lengthCm && t('centimetres', { value: n(current.lengthCm) }),
    },
    { label: t('notes'), value: current.notes },
  ].filter((info) => info.value);
});
</script>
