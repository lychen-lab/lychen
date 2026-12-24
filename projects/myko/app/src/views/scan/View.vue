<template>
  <section class="flex flex-col gap-4">
    <h1 class="font-lexend text-2xl font-bold">{{ t('title') }}</h1>

    <!-- Always in the page: the scanner shows the camera in it when it starts. -->
    <div
      v-show="!problem"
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

    <template v-if="problem">
      <p role="alert">{{ t(`problem_${problem}`) }}</p>
      <Button
        variant="outline"
        :label="t('retry')"
        @click="start()"
      />

      <form
        class="flex flex-col gap-1.5"
        @submit.prevent="searchLabel"
      >
        <Label for="scan-search">{{ t('search') }}</Label>
        <div class="flex gap-2">
          <Input
            id="scan-search"
            v-model="search"
            type="search"
            class="min-w-0 flex-1"
            :placeholder="t('search_placeholder')"
          />
          <Button
            type="submit"
            :label="t('search_submit')"
            :disabled="search.trim() === ''"
          />
        </div>
      </form>
    </template>
  </section>
</template>

<script lang="ts" setup>
import { onMounted, ref, useTemplateRef } from 'vue';
import { useRouter } from 'vue-router';

import { useTitle } from '@vueuse/core';

import { TITLE_TEMPLATE } from '@lychen/typescript-myko/constants/App';
import { resolveScannedContent, SCAN_RESULT_TYPE } from '@lychen/typescript-myko/scan/scanResult';
import { Button } from '@lychen/vue-components-core/button';
import { Input } from '@lychen/vue-components-core/input';
import { Label } from '@lychen/vue-components-core/label';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import {
  QR_SCANNER_STATE,
  useQrScanner,
} from '@lychen/vue-business-myko-core/common/composables/use-qr-scanner/useQrScanner';

import { ROUTE_NAME } from '@/router/routeNames';

import { MESSAGES, TRANSLATION_KEY } from './i18n';

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

useTitle(() => t('title'), { titleTemplate: TITLE_TEMPLATE });

const MAX_NOT_MYKO_LENGTH = 200;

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
      // A code can hold thousands of characters: the message shows the start of it.
      notMyko.value =
        result.content.length > MAX_NOT_MYKO_LENGTH
          ? `${result.content.slice(0, MAX_NOT_MYKO_LENGTH)}…`
          : result.content;
    }
  },
});

// The screen opens on the camera; leaving it lets the camera go (the scanner stops with the scope).
onMounted(start);

// The manual search, when the camera cannot be used: the list of logs, filtered by the label typed
// (the list keeps its filters in the URL).
const search = ref('');

function searchLabel() {
  router.push({ name: ROUTE_NAME.Logs, query: { label: search.value.trim() } });
}
</script>
