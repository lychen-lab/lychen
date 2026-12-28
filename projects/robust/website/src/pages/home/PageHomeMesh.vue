<template>
  <Container>
    <div
      class="flex flex-col-reverse items-stretch rounded-3xl bg-secondary-container text-on-secondary-container outline outline-offset-4 outline-secondary-container xl:flex-row"
    >
      <div class="flex flex-col gap-6 p-8 md:basis-1/2 md:p-20">
        <Title variant="h2">{{ t('mesh.title') }}</Title>
        <Paragraph variant="website-highlight">{{ t('mesh.highlight_text') }}</Paragraph>
        <div class="flex flex-col gap-4">
          <div class="rounded-xl bg-secondary/90 p-4 text-on-secondary">
            {{ t('mesh.text_block_1') }}
          </div>
          <div class="rounded-xl bg-secondary/70 p-4 text-on-secondary xl:translate-x-1/10">
            {{ t('mesh.text_block_2') }}
          </div>
          <div class="rounded-xl bg-secondary/50 p-4 text-on-secondary">
            {{ t('mesh.text_block_3') }}
          </div>
        </div>
      </div>
      <div
        class="flex h-[300px] flex-col items-center justify-center rounded-t-3xl bg-cover xl:h-auto xl:basis-1/2 xl:rounded-tl-none xl:rounded-br-3xl"
        :style="`background-image: url('${ImageUrl}');`"
      ></div>
    </div>
  </Container>
</template>

<script setup lang="ts">
import ImageUrl from './assets/Collaborate.webp';
import { messages, TRANSLATION_KEY } from './i18n';
import Container from '@lychen/vue-components-website/container/Container.vue';
import Title from '@lychen/vue-components-website/title/Title.vue';
import Paragraph from '@lychen/vue-components-website/paragraph/Paragraph.vue';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';

const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });
</script>
