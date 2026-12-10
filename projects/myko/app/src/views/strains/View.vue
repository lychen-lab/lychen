<template>
  <section class="flex flex-col gap-6">
    <div class="flex items-center justify-between gap-3">
      <h1 class="font-lexend text-2xl font-bold">{{ t('title') }}</h1>
      <RouterLink :to="{ name: ROUTE_NAME.StrainNew }">
        <Button
          size="sm"
          :label="t('new')"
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
      v-else-if="!strains.data.value || !species.data.value"
      class="flex flex-col gap-3"
    >
      <Skeleton class="h-14" />
      <Skeleton class="h-14" />
    </div>
    <p
      v-else-if="strains.data.value.member.length === 0"
      class="text-on-surface/70"
    >
      {{ t('empty') }}
    </p>
    <ul
      v-else
      class="flex flex-col divide-y divide-current/10 rounded-xl bg-surface-container"
    >
      <li
        v-for="strain in strains.data.value.member"
        :key="strain.id"
        class="flex items-center gap-2 pr-2"
      >
        <RouterLink
          :to="{ name: ROUTE_NAME.StrainEdit, params: { uuid: strain.id } }"
          class="flex min-h-14 min-w-0 flex-1 flex-col justify-center px-4 py-2"
        >
          <span class="font-medium">{{ strain.name }}</span>
          <span class="text-sm text-on-surface/70">{{ details(strain) }}</span>
        </RouterLink>
        <StrainDeleteDialog :strain="strain" />
      </li>
    </ul>
  </section>
</template>

<script lang="ts" setup>
import { computed } from 'vue';

import { useTitle } from '@vueuse/core';

import type { Strain } from '@lychen/typescript-front-model-business/mushroom/Strain';
import { TITLE_TEMPLATE } from '@lychen/typescript-myko/constants/App';
import { Button } from '@lychen/vue-components-core/button';
import { Skeleton } from '@lychen/vue-components-core/skeleton';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useSpeciesLabels } from '@lychen/vue-myko/composables/use-species-labels/useSpeciesLabels';
import { useGetFungusSpecies } from '@lychen/vue-myko-api/endpoint/fungus-species/get-fungus-species';
import { useGetStrains } from '@lychen/vue-myko-api/endpoint/strain/get-strains';

import { ROUTE_NAME } from '@/router/routeNames';

import { MESSAGES, TRANSLATION_KEY } from './i18n';
import StrainDeleteDialog from './StrainDeleteDialog.vue';

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });
const { fungusSpeciesLabel } = useSpeciesLabels();

useTitle(() => t('title'), { titleTemplate: TITLE_TEMPLATE });

// The first page is enough in v0: a person has a handful of strains. A strain only gives its
// species' uuid: the name comes from the reference list, which is short and asked whole.
const strains = useGetStrains();
const species = useGetFungusSpecies({ pagination: false });

const loadFailed = computed(
  () =>
    (strains.isError.value && !strains.data.value) ||
    (species.isError.value && !species.data.value),
);

// "Shiitake · Champignons du Sud": the species, then the supplier when there is one.
function details(strain: Pick<Strain, 'fungusSpecies' | 'supplier'>) {
  const found = species.data.value?.member.find((item) => item.id === strain.fungusSpecies?.id);
  return [fungusSpeciesLabel(found), strain.supplier].filter(Boolean).join(' · ');
}
</script>
