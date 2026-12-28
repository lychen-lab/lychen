<template>
  <Container class="flex flex-col items-start gap-6 pt-20">
    <Title variant="h1">{{ t('title') }}</Title>
    <Paragraph
      variant="website-default"
      class="max-w-3xl opacity-80"
      >{{ t('intro') }}</Paragraph
    >
  </Container>

  <Container class="flex flex-col gap-8">
    <Title variant="h2">{{ t('steps_title') }}</Title>
    <ol class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
      <li
        v-for="(step, index) in steps"
        :key="index"
        class="flex flex-col gap-2 rounded-2xl bg-surface-container p-6"
      >
        <span
          class="font-lexend text-3xl font-extrabold text-primary"
          aria-hidden="true"
          >{{ index + 1 }}</span
        >
        <Title variant="h3">{{ rt(step.title) }}</Title>
        <Paragraph class="opacity-80">{{ rt(step.content) }}</Paragraph>
      </li>
    </ol>
  </Container>

  <Container class="flex flex-col gap-6">
    <Title variant="h2">{{ t('faq_title') }}</Title>
    <div class="flex flex-col divide-y divide-surface-container-highest">
      <details
        v-for="(item, index) in faq"
        :key="index"
        class="group py-4"
      >
        <summary class="cursor-pointer text-lg font-medium">{{ rt(item.question) }}</summary>
        <Paragraph class="pt-2 opacity-80">{{ rt(item.answer) }}</Paragraph>
      </details>
    </div>
  </Container>

  <Container class="flex flex-col items-start gap-4 pb-20">
    <Title variant="h2">{{ t('cta_title') }}</Title>
    <div class="flex flex-col gap-2 sm:flex-row">
      <a
        :href="links.proposeSpace.href"
        :target="links.proposeSpace.target"
      >
        <Button>{{ tLayout('nav.cta_proposal') }}</Button>
      </a>
      <a
        :href="links.findSpace.href"
        :target="links.findSpace.target"
      >
        <Button class="bg-surface-container-highest text-on-surface">{{
          tLayout('nav.cta_request')
        }}</Button>
      </a>
    </div>
  </Container>
</template>

<script lang="ts" setup>
import { computed } from 'vue';
import { useI18nExtended, usePrefixedI18n } from '@lychen/vue-i18n/composables/useI18nExtended';
import { Container } from '@lychen/vue-components-website/container';
import { Title } from '@lychen/vue-components-website/title';
import { Paragraph } from '@lychen/vue-components-website/paragraph';
import { Button } from '@lychen/vue-components-core/button';
import { useAppLinks } from '@/composables/useAppLinks';
import { useExtendedHead } from '@lychen/vue-unhead/useExtendedHead';
import { CONFIG as LAYOUT_CONFIG } from '@/layouts/i18n';
import { messages, TRANSLATION_KEY } from './i18n';

const { t, tm, rt } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });
const links = useAppLinks();
const { t: tLayout } = usePrefixedI18n(LAYOUT_CONFIG);

// `tm` returns vue-i18n's deeply-recursive LocaleMessage type: flattened here to the known shapes.
const steps = computed(
  () => tm(`${TRANSLATION_KEY}.steps`) as { title: string; content: string }[],
);
const faq = computed(() => tm(`${TRANSLATION_KEY}.faq`) as { question: string; answer: string }[]);

useExtendedHead(t);
</script>
