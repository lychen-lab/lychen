<template>
  <section class="flex flex-col gap-3">
    <div class="flex flex-col gap-1">
      <h2 class="font-semibold">
        {{ t('title', { count: photos.length, max: AREA_PROPOSAL_PHOTO_LIMITS.count }) }}
      </h2>
      <p class="text-xs text-on-surface/60">{{ t('hint', { size: MAX_MEGABYTES }) }}</p>
    </div>

    <p
      v-if="photos.length === 0 && uploading === 0"
      class="text-sm text-on-surface/60"
    >
      {{ t('empty') }}
    </p>
    <ul
      v-else
      class="grid grid-cols-2 gap-2 sm:grid-cols-3"
    >
      <li
        v-for="(photo, index) in photos"
        :key="photo.id"
        class="relative aspect-4/3 overflow-hidden rounded-xl bg-surface-container"
        :data-photo="photo.id"
      >
        <img
          :src="photo.url"
          :alt="t('photo_alt', { position: index + 1 })"
          class="size-full object-cover"
          loading="lazy"
          decoding="async"
        />
        <span
          v-if="index === 0"
          class="absolute top-1.5 left-1.5 rounded-full bg-lime-50 px-2 py-0.5 text-xs font-medium text-lime-800"
        >
          {{ t('cover') }}
        </span>
        <div
          v-if="editable"
          class="absolute inset-x-1.5 bottom-1.5 flex justify-between"
        >
          <div class="flex gap-1">
            <button
              v-if="index > 0"
              type="button"
              :class="CONTROL"
              :aria-label="t('move_before', { position: index + 1 })"
              :disabled="busy"
              data-move-before
              @click="emit('move', photo.id, index - 1)"
            >
              <IconChevronLeft class="size-4" />
            </button>
            <button
              v-if="index < photos.length - 1"
              type="button"
              :class="CONTROL"
              :aria-label="t('move_after', { position: index + 1 })"
              :disabled="busy"
              data-move-after
              @click="emit('move', photo.id, index + 1)"
            >
              <IconChevronRight class="size-4" />
            </button>
          </div>
          <button
            type="button"
            :class="CONTROL"
            :aria-label="t('remove', { position: index + 1 })"
            :disabled="busy"
            data-remove
            @click="emit('remove', photo.id)"
          >
            <IconTrash class="size-4" />
          </button>
        </div>
      </li>
      <li
        v-for="index in uploading"
        :key="`uploading-${index}`"
        class="flex aspect-4/3 items-center justify-center rounded-xl bg-surface-container text-xs text-on-surface/60"
        role="status"
      >
        {{ t('uploading') }}
      </li>
    </ul>

    <ul
      v-if="messages.length"
      role="alert"
      class="flex flex-col gap-1 text-sm text-negative"
    >
      <li
        v-for="message in messages"
        :key="message"
      >
        {{ message }}
      </li>
    </ul>

    <label
      v-if="editable"
      class="flex cursor-pointer items-center gap-2 self-start rounded-full border border-on-surface/20 px-4 py-2 text-sm font-medium has-disabled:cursor-not-allowed has-disabled:opacity-50"
    >
      <IconCamera class="size-4" />
      {{ t('add') }}
      <input
        type="file"
        class="sr-only"
        multiple
        :accept="ACCEPT"
        :disabled="busy || remaining <= 0"
        data-add
        @change="choose"
      />
    </label>
  </section>
</template>

<script lang="ts" setup>
import { computed, ref, watch } from 'vue';
import {
  AREA_PROPOSAL_PHOTO_CONTENT_TYPE,
  AREA_PROPOSAL_PHOTO_LIMITS,
  type AreaProposalPhoto,
} from '@lychen/typescript-front-model-business/area/AreaProposalPhoto';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import IconCamera from '@lychen/vue-icons/IconCamera.vue';
import IconChevronLeft from '@lychen/vue-icons/IconChevronLeft.vue';
import IconChevronRight from '@lychen/vue-icons/IconChevronRight.vue';
import IconTrash from '@lychen/vue-icons/IconTrash.vue';
import { MESSAGES, TRANSLATION_KEY } from './i18n';

/**
 * A draft's photos, for its owner to add, order and remove. It knows no API: it emits the files
 * chosen, already held to the API's rules (type, size, how many), and the screen uploads them and
 * says how many are on their way (`uploading`). A file it leaves out is named, with why.
 */
const props = defineProps<{
  photos: WithRequired<AreaProposalPhoto, 'id' | 'url'>[];
  /** The photos can change: the proposal is a draft. */
  editable?: boolean;
  /** How many uploads are running. */
  uploading?: number;
  /** A change is running: the buttons wait. */
  busy?: boolean;
  /** What the API answered when it refused, already worded for the person. */
  errorMessage?: string;
}>();

const emit = defineEmits<{
  add: [files: File[]];
  remove: [id: string];
  /** To this rank, from 0 (the cover). */
  move: [id: string, position: number];
}>();

const { t } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });

const CONTROL =
  'flex size-7 items-center justify-center rounded-full bg-black/50 text-white backdrop-blur-sm transition hover:bg-black/70 disabled:opacity-50';
const TYPES: readonly string[] = Object.values(AREA_PROPOSAL_PHOTO_CONTENT_TYPE);
const ACCEPT = TYPES.join(',');
const MAX_MEGABYTES = AREA_PROPOSAL_PHOTO_LIMITS.size / (1024 * 1024);

const uploading = computed(() => props.uploading ?? 0);
const remaining = computed(
  () => AREA_PROPOSAL_PHOTO_LIMITS.count - props.photos.length - uploading.value,
);

const rejections = ref<string[]>([]);
const messages = computed(() =>
  props.errorMessage ? [...rejections.value, props.errorMessage] : rejections.value,
);
// A new answer of the API replaces what the last choice left out.
watch(
  () => props.errorMessage,
  () => (rejections.value = []),
);

function choose(event: Event) {
  const input = event.target as HTMLInputElement;
  const files = Array.from(input.files ?? []);
  // The same file can be chosen again, after a failure.
  input.value = '';

  const rejected: string[] = [];
  const valid = files.filter((file) => {
    if (!TYPES.includes(file.type)) {
      rejected.push(t('rejected_type', { name: file.name }));
      return false;
    }
    if (file.size > AREA_PROPOSAL_PHOTO_LIMITS.size) {
      rejected.push(t('rejected_size', { name: file.name, size: MAX_MEGABYTES }));
      return false;
    }
    return true;
  });
  const kept = valid.slice(0, Math.max(remaining.value, 0));
  if (kept.length < valid.length) {
    rejected.push(
      t('rejected_count', {
        max: AREA_PROPOSAL_PHOTO_LIMITS.count,
        count: valid.length - kept.length,
      }),
    );
  }

  rejections.value = rejected;
  if (kept.length) {
    emit('add', kept);
  }
}
</script>
