<template>
  <section
    v-if="rules.length"
    class="flex flex-col gap-2"
  >
    <h2 class="font-semibold">{{ t('title') }}</h2>
    <ul class="flex list-disc flex-col gap-1 pl-5 text-sm text-on-surface/80">
      <li
        v-for="(rule, index) in rules"
        :key="index"
      >
        {{ rule }}
      </li>
    </ul>
  </section>
</template>

<script lang="ts" setup>
import type { AreaProposal } from '@lychen/typescript-front-model-business/area/AreaProposal';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import { MESSAGES, TRANSLATION_KEY } from './i18n';

/** What one agrees to when using the space, nothing when its owner set none. */
defineProps<{ rules: NonNullable<AreaProposal['rules']> }>();

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });
</script>
