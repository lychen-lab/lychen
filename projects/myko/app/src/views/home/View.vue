<template>
  <section class="flex flex-1 flex-col items-center justify-center gap-6 text-center">
    <img
      src="/icons/myko.svg"
      alt=""
      class="size-24"
    />
    <div class="flex flex-col gap-2">
      <h1 class="font-lexend text-4xl font-bold">{{ t('title') }}</h1>
      <p class="text-on-surface/70">{{ t('tagline') }}</p>
    </div>
    <div
      v-if="hasNoZone"
      class="flex flex-col items-center gap-4"
    >
      <p class="max-w-xs text-on-surface/70">{{ t('first_zone_hint') }}</p>
      <RouterLink :to="{ name: ROUTE_NAME.ZoneNew }">
        <Button :label="t('first_zone_action')" />
      </RouterLink>
    </div>
  </section>
</template>

<script lang="ts" setup>
import { computed } from 'vue';

import { useTitle } from '@vueuse/core';

import { TITLE_TEMPLATE } from '@lychen/typescript-myko/constants/App';
import { Button } from '@lychen/vue-components-core/button';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useGetZones } from '@lychen/vue-myko-api/endpoint/zone/get-zones';

import { ROUTE_NAME } from '@/router/routeNames';

import { MESSAGES, TRANSLATION_KEY } from './i18n';

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

useTitle(() => t('page_title'), { titleTemplate: TITLE_TEMPLATE });

// A first launch is a person with no zone: one is enough to know. While the answer is awaited, or
// if it fails, the screen stays as it is. The answer kept from before is not trusted until it is
// fetched again: after the first zone is created, it still says there is none.
const zones = useGetZones({ itemsPerPage: 1 });
const hasNoZone = computed(
  () => zones.isFetchedAfterMount.value && zones.data.value?.member.length === 0,
);
</script>
