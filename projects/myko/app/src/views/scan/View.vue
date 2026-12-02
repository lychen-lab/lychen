<template>
  <section class="flex flex-col gap-4">
    <h1 class="font-lexend text-2xl font-bold">{{ t('title') }}</h1>

    <!-- Always in the page: the scanner shows the camera in it when it starts. -->
    <div
      v-show="state !== QR_SCANNER_STATE.Problem"
      class="flex flex-col gap-2"
    >
      <video
        ref="video"
        class="aspect-square w-full rounded-xl bg-black object-cover"
        :aria-label="t('camera')"
        muted
        playsinline
      />
      <p
        role="status"
        class="text-on-surface/70"
      >
        {{ state === QR_SCANNER_STATE.Scanning ? t('aim') : t('starting') }}
      </p>
    </div>

    <!-- What a code that is not a label says, as text: never a link, whatever the code holds. -->
    <p
      v-if="notMyko !== undefined"
      role="alert"
      class="rounded-xl bg-surface-container px-4 py-3 break-all"
    >
      {{ t('not_myko', { content: notMyko }) }}
    </p>

    <template v-if="state === QR_SCANNER_STATE.Problem && problem">
      <p role="alert">{{ t(`problem_${problem}`) }}</p>
      <Button
        variant="outline"
        :label="t('retry')"
        @click="start()"
      />

      <div class="flex flex-col gap-1.5">
        <Label for="scan-search">{{ t('search') }}</Label>
        <Input
          id="scan-search"
          v-model="search"
          type="search"
          :placeholder="t('search_placeholder')"
        />
      </div>
      <p
        v-if="logs.isError.value"
        role="alert"
        class="text-negative"
      >
        {{ t('search_error') }}
      </p>
      <ul
        v-else-if="logs.data.value && logs.data.value.member.length > 0"
        class="flex flex-col divide-y divide-current/10 rounded-xl bg-surface-container"
      >
        <li
          v-for="log in logs.data.value.member"
          :key="log.id"
        >
          <RouterLink
            :to="{ name: ROUTE_NAME.LogDetail, params: { uuid: log.id } }"
            class="flex min-h-14 items-center px-4 font-medium"
          >
            {{ log.label }}
          </RouterLink>
        </li>
      </ul>
      <p
        v-else-if="logs.data.value"
        class="text-on-surface/70"
      >
        {{ t('search_empty') }}
      </p>
    </template>
  </section>
</template>

<script lang="ts" setup>
import { computed, onMounted, ref, useTemplateRef } from 'vue';
import { useRouter } from 'vue-router';

import { refDebounced, useTitle } from '@vueuse/core';

import { TITLE_TEMPLATE } from '@lychen/typescript-myko/constants/App';
import { resolveScannedContent, SCAN_RESULT_TYPE } from '@lychen/typescript-myko/scan/scanResult';
import { Button } from '@lychen/vue-components-core/button';
import { Input } from '@lychen/vue-components-core/input';
import { Label } from '@lychen/vue-components-core/label';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import {
  QR_SCANNER_STATE,
  useQrScanner,
} from '@lychen/vue-myko/composables/use-qr-scanner/useQrScanner';
import { useGetMushroomLogs } from '@lychen/vue-myko-api/endpoint/mushroom-log/get-mushroom-logs';

import { ROUTE_NAME } from '@/router/routeNames';

import { MESSAGES, TRANSLATION_KEY } from './i18n';

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

useTitle(() => t('title'), { titleTemplate: TITLE_TEMPLATE });

const router = useRouter();
const video = useTemplateRef('video');

// The last code that was not a label, until another code is read.
const notMyko = ref<string>();

const { state, problem, start } = useQrScanner({
  video,
  onScan(content) {
    const result = resolveScannedContent(content);

    if (result.type === SCAN_RESULT_TYPE.MushroomLog) {
      router.push({ name: ROUTE_NAME.LogDetail, params: { uuid: result.uuid } });
    } else {
      notMyko.value = result.content;
    }
  },
});

// The screen opens on the camera; leaving it lets the camera go (the scanner stops with the scope).
onMounted(start);

// The manual search, when the camera cannot be used: the logs whose label holds what is typed.
const search = ref('');
const term = refDebounced(
  computed(() => search.value.trim()),
  300,
);
const logs = useGetMushroomLogs(() => ({ label: term.value, pagination: false }), {
  enabled: computed(() => term.value !== ''),
});
</script>
