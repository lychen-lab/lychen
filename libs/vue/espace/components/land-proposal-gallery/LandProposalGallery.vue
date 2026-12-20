<template>
  <div class="relative size-full">
    <img
      v-if="photos.length === 0"
      :src="placeholder"
      :alt="t('placeholder_alt')"
      class="size-full object-cover"
      decoding="async"
    />
    <template v-else>
      <!-- Scroll snapping: a swipe on a phone, the buttons or a trackpad elsewhere. -->
      <ul
        ref="strip"
        class="flex size-full snap-x snap-mandatory scrollbar-none overflow-x-auto overscroll-x-contain"
        @scroll.passive="onScroll"
      >
        <li
          v-for="(photo, index) in photos"
          :key="photo.id"
          class="size-full shrink-0 snap-center"
        >
          <img
            :src="photo.url"
            :alt="t('photo_alt', { title, position: index + 1, count: photos.length })"
            class="size-full object-cover"
            :loading="index === 0 ? 'eager' : 'lazy'"
            decoding="async"
          />
        </li>
      </ul>
      <template v-if="photos.length > 1">
        <button
          type="button"
          :class="[CONTROL, 'left-3']"
          :aria-label="t('previous')"
          :disabled="current === 0"
          @click="go(current - 1)"
        >
          <IconChevronLeft class="size-5" />
        </button>
        <button
          type="button"
          :class="[CONTROL, 'right-3']"
          :aria-label="t('next')"
          :disabled="current === photos.length - 1"
          @click="go(current + 1)"
        >
          <IconChevronRight class="size-5" />
        </button>
        <p
          class="absolute right-3 bottom-3 rounded-full bg-black/50 px-2 py-0.5 text-xs text-white"
          data-counter
        >
          {{ current + 1 }} / {{ photos.length }}
        </p>
      </template>
    </template>
  </div>
</template>

<script lang="ts" setup>
import { ref, useTemplateRef } from 'vue';
import type { AreaProposalPhoto } from '@lychen/typescript-front-model-business/area/AreaProposalPhoto';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import IconChevronLeft from '@lychen/vue-icons/IconChevronLeft.vue';
import IconChevronRight from '@lychen/vue-icons/IconChevronRight.vue';
import { MESSAGES, TRANSLATION_KEY } from './i18n';

/**
 * A proposal's photos, one at a time, filling the box it is given. Without any, the
 * `placeholder`, a neutral illustration that cannot be taken for the place.
 */
defineProps<{
  photos: WithRequired<AreaProposalPhoto, 'id' | 'url'>[];
  /** The proposal's title, which words each photo's alternative text. */
  title: string;
  placeholder: string;
}>();

const CONTROL =
  'absolute top-1/2 flex size-9 -translate-y-1/2 items-center justify-center rounded-full bg-black/40 text-white backdrop-blur-sm transition hover:bg-black/60 disabled:opacity-0';

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

const strip = useTemplateRef<HTMLUListElement>('strip');
const current = ref(0);

function onScroll() {
  const element = strip.value;
  if (element && element.clientWidth > 0) {
    current.value = Math.round(element.scrollLeft / element.clientWidth);
  }
}

function go(index: number) {
  const element = strip.value;
  current.value = index;
  element?.scrollTo?.({ left: index * element.clientWidth, behavior: 'smooth' });
}
</script>
