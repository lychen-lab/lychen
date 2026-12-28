<template>
  <div
    class="flex max-w-[275px] min-w-[275px] flex-col rounded-3xl border border-on-surface/5 bg-surface-container-low p-2 text-left"
    :data-uuid="proposal.uuid"
    :class="clickable ? 'cursor-pointer hover:shadow-md' : 'cursor-default'"
  >
    <div class="relative aspect-square overflow-hidden rounded-2xl">
      <img
        :src="image"
        :alt="proposal.title ?? ''"
        class="size-full object-cover"
        loading="lazy"
        decoding="async"
      />
      <Button
        v-if="displayFavoriteButton"
        class="absolute top-2 right-2 bg-surface text-on-surface"
        icon-only
        size="xs"
        @click.stop.prevent="emit('favorite')"
        ><template #icon
          ><IconHeart
            v-if="!isFavorite"
            class="size-3!" /><IconHeartFilled
            v-else
            class="size-3! text-red-700" /></template
      ></Button>
      <div
        v-if="displayCity && proposal.city"
        class="absolute bottom-2 left-2 flex items-center gap-1 rounded-lg bg-lime-50 px-2 py-0.5 text-[0.8rem] text-lime-800"
      >
        <IconMapPin class="size-4!" /> {{ proposal.city }}
      </div>
    </div>
    <div class="flex grow flex-col justify-between gap-4 p-4">
      <div class="flex flex-col gap-1">
        <h3 class="line-clamp-3 font-bold">{{ proposal.title }}</h3>
        <p class="line-clamp-3 text-sm opacity-70">{{ proposal.description }}</p>
      </div>
      <div class="flex items-center gap-4 text-xs">
        <div class="flex items-center gap-1">
          <IconSquareDashed class="size-4! text-lime-700 dark:text-lime-200" />{{
            n(proposal.surfaceToShare ?? 0, 'square-meter')
          }}
        </div>
        <div
          v-if="proposal.altitude != null"
          class="flex items-center gap-1"
          data-altitude
        >
          <IconMountain class="size-4! text-lime-700 dark:text-lime-200" />{{
            n(proposal.altitude, 'meter')
          }}
        </div>
        <div
          v-if="proposal.distance != null"
          class="flex items-center gap-1"
          data-distance
        >
          <IconMapPin class="size-4! text-lime-700 dark:text-lime-200" />{{
            n(proposal.distance, KILOMETRES)
          }}
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import IconHeart from '@lychen/vue-icons/IconHeart.vue';
import IconHeartFilled from '@lychen/vue-icons/IconHeartFilled.vue';
import IconMapPin from '@lychen/vue-icons/IconMapPin.vue';
import IconMountain from '@lychen/vue-icons/IconMountain.vue';
import IconSquareDashed from '@lychen/vue-icons/IconSquareDashed.vue';
import Button from '@lychen/vue-components-core/button/Button.vue';
import { usePrefixedI18n } from '@lychen/vue-i18n/composables/useI18nExtended';

interface Props {
  proposal: {
    uuid: string;
    title?: string | null;
    description?: string | null;
    city?: string | null;
    surfaceToShare?: number | null;
    altitude?: number | null;
    /** In km, from the point a search was made around. */
    distance?: number | null;
  };
  /** The picture of the place: the API has none yet, the page chooses it. */
  image: string;
  isFavorite?: boolean;
  clickable?: boolean;
  displayCity?: boolean;
  displayFavoriteButton?: boolean;
}

defineProps<Props>();

interface Events {
  (e: 'click'): void;
  (e: 'favorite'): void;
}
const emit = defineEmits<Events>();

const { n } = usePrefixedI18n();

// A distance the API gives to about a kilometre, so with one decimal at most.
const KILOMETRES = {
  style: 'unit',
  unit: 'kilometer',
  unitDisplay: 'short',
  maximumFractionDigits: 1,
} as const;
</script>
