<template>
  <section class="flex flex-col gap-6">
    <h1 class="font-lexend text-2xl font-bold">{{ t('title') }}</h1>

    <!-- Once the batch is over: what was created, and each log that failed with why. -->
    <div
      v-if="results"
      class="flex flex-col gap-4"
    >
      <p
        role="status"
        class="text-lg font-medium"
      >
        {{ t('created', { count: created }, created) }}
      </p>
      <template v-if="failures.length > 0">
        <p
          role="alert"
          class="text-negative"
        >
          {{ t('failed', { count: failures.length }) }}
        </p>
        <ul class="flex flex-col divide-y divide-current/10 rounded-xl bg-surface-container">
          <li
            v-for="failure in failures"
            :key="failure.label"
            class="flex flex-col gap-0.5 px-4 py-2"
          >
            <span class="font-medium">{{ failure.label }}</span>
            <span class="text-sm text-on-surface/70">{{ failure.reason }}</span>
          </li>
        </ul>
      </template>
      <div class="flex flex-col gap-3">
        <RouterLink
          :to="{ name: ROUTE_NAME.Logs }"
          class="block"
        >
          <Button
            class="w-full"
            :label="t('see_logs')"
          />
        </RouterLink>
        <Button
          variant="outline"
          :label="t('again')"
          @click="mutation.reset()"
        />
      </div>
    </div>

    <p
      v-else-if="loadFailed"
      role="alert"
      class="text-negative"
    >
      {{ t('load_error') }}
    </p>
    <Skeleton
      v-else-if="!zones.data.value || !woodSpecies.data.value || !strainOptions"
      class="h-96"
    />
    <template v-else>
      <MushroomLogBatchForm
        :zones="zones.data.value.member"
        :wood-species="woodSpecies.data.value.member"
        :strains="strainOptions"
        :submitting="mutation.isPending.value"
        @submit="mutation.mutate"
      />
      <div
        v-if="progress && mutation.isPending.value"
        class="flex flex-col gap-2"
      >
        <!-- The shared Progress takes a percentage. -->
        <Progress :model-value="(progress.done / progress.total) * 100" />
        <p
          role="status"
          class="text-sm text-on-surface/70"
        >
          {{ t('progress', { done: progress.done, total: progress.total }) }}
        </p>
      </div>
    </template>
  </section>
</template>

<script lang="ts" setup>
import { computed } from 'vue';

import { useTitle } from '@vueuse/core';

import { BULK_ITEM_STATUS } from '@lychen/typescript-myko/bulk/runBulk';
import { TITLE_TEMPLATE } from '@lychen/typescript-myko/constants/App';
import { Button } from '@lychen/vue-components-core/button';
import { Progress } from '@lychen/vue-components-core/progress';
import { Skeleton } from '@lychen/vue-components-core/skeleton';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import MushroomLogBatchForm from '@lychen/vue-business-myko-core/mushroom-log/forms/batch/MushroomLogBatchForm.vue';
import { useCreateMushroomLogBatch } from '@lychen/vue-business-myko-api/composables/use-create-mushroom-log-batch/useCreateMushroomLogBatch';
import { useGetFungusSpecies } from '@lychen/vue-business-myko-api/endpoints/fungus-species/get-fungus-species';
import { useGetStrains } from '@lychen/vue-business-myko-api/endpoints/strain/get-strains';
import { useGetWoodSpecies } from '@lychen/vue-business-myko-api/endpoints/wood-species/get-wood-species';
import { useGetZones } from '@lychen/vue-business-myko-api/endpoints/zone/get-zones';

import { ROUTE_NAME } from '@/router/routeNames';

import { batchFailure } from './batchFailure';
import { MESSAGES, TRANSLATION_KEY } from './i18n';

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

useTitle(() => t('title'), { titleTemplate: TITLE_TEMPLATE });

// The form picks among whole lists, which are short. A strain only gives the uuid of its species:
// its name comes from the species' list.
const zones = useGetZones({ pagination: false });
const woodSpecies = useGetWoodSpecies({ pagination: false });
const strains = useGetStrains({ pagination: false });
const fungusSpecies = useGetFungusSpecies({ pagination: false });

const loadFailed = computed(() =>
  [zones, woodSpecies, strains, fungusSpecies].some(
    (query) => query.isError.value && !query.data.value,
  ),
);

const strainOptions = computed(() => {
  if (!strains.data.value || !fungusSpecies.data.value) {
    return undefined;
  }
  const species = fungusSpecies.data.value.member;
  return strains.data.value.member.map((strain) => ({
    ...strain,
    species: species.find((item) => item.uuid === strain.fungusSpecies),
  }));
});

// One log after the other, each inoculated before the next: a refused log never stops the others.
const { mutation, progress } = useCreateMushroomLogBatch();
const results = computed(() => mutation.data.value);

// A log whose inoculation failed exists: it counts here, and shows in the failures below.
const created = computed(
  () => results.value?.filter((result) => result.item.mushroomLogUuid).length ?? 0,
);

const failures = computed(() =>
  (results.value ?? []).flatMap((result) => {
    if (result.status !== BULK_ITEM_STATUS.Failed) {
      return [];
    }
    const { reason, detail } = batchFailure(result.item, result.error);
    return [{ label: result.item.label, reason: t(`failure.${reason}`, { detail: detail ?? '' }) }];
  }),
);
</script>
