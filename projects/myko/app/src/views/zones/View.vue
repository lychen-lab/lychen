<template>
  <section class="flex flex-col gap-6">
    <div class="flex items-center justify-between gap-3">
      <h1 class="font-lexend text-2xl font-bold">{{ t('title') }}</h1>
      <RouterLink :to="{ name: ROUTE_NAME.ZoneNew }">
        <Button
          size="sm"
          :label="t('new')"
        />
      </RouterLink>
    </div>

    <p
      v-if="zones.isError.value && !zones.data.value"
      role="alert"
      class="text-negative"
    >
      {{ t('load_error') }}
    </p>
    <div
      v-else-if="!zones.data.value"
      class="flex flex-col gap-3"
    >
      <Skeleton class="h-14" />
      <Skeleton class="h-14" />
    </div>
    <p
      v-else-if="zones.data.value.member.length === 0"
      class="text-on-surface/70"
    >
      {{ t('empty') }}
    </p>
    <ul
      v-else
      class="flex flex-col divide-y divide-current/10 rounded-xl bg-surface-container"
    >
      <li
        v-for="zone in zones.data.value.member"
        :key="zone.uuid"
        class="flex items-center gap-2 pr-2"
      >
        <RouterLink
          :to="{ name: ROUTE_NAME.ZoneEdit, params: { uuid: zone.uuid } }"
          class="flex min-h-14 min-w-0 flex-1 flex-col justify-center px-4 py-2"
        >
          <span class="font-medium">{{ zone.name }}</span>
          <span
            v-if="zone.description"
            class="line-clamp-2 text-sm text-on-surface/70"
          >
            {{ zone.description }}
          </span>
        </RouterLink>
        <ZoneDeleteDialog :zone="zone" />
      </li>
    </ul>
  </section>
</template>

<script lang="ts" setup>
import { useTitle } from '@vueuse/core';

import { TITLE_TEMPLATE } from '@lychen/typescript-myko/constants/App';
import { Button } from '@lychen/vue-components-core/button';
import { Skeleton } from '@lychen/vue-components-core/skeleton';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { useGetZones } from '@lychen/vue-business-myko-api/endpoints/zone/get-zones';

import { ROUTE_NAME } from '@/router/routeNames';

import { MESSAGES, TRANSLATION_KEY } from './i18n';
import ZoneDeleteDialog from './ZoneDeleteDialog.vue';

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

useTitle(() => t('title'), { titleTemplate: TITLE_TEMPLATE });

// The first page is enough in v0: a person has a handful of zones.
const zones = useGetZones();
</script>
