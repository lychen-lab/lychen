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
  </section>
</template>

<script lang="ts" setup>
import { useTitle } from '@vueuse/core';

import { TITLE_TEMPLATE } from '@lychen/typescript-myko/constants/App';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';

import { MESSAGES, TRANSLATION_KEY } from './i18n';

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

useTitle(() => t('page_title'), { titleTemplate: TITLE_TEMPLATE });
</script>
