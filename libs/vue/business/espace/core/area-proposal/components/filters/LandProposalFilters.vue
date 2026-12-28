<template>
  <div class="flex flex-col gap-2">
    <div class="grid grid-cols-2 gap-2">
      <select
        :value="filters.areaType ?? ''"
        :aria-label="t('area_type')"
        :class="FIELD"
        data-filter="areaType"
        @change="emit('update', { areaType: areaTypeOf(value($event)) })"
      >
        <option value="">{{ t('all_area_types') }}</option>
        <option
          v-for="type in AREA_TYPES"
          :key="type"
          :value="type"
        >
          {{ areaTypeLabel(type) }}
        </option>
      </select>
      <select
        :value="filters.minSurface ?? ''"
        :aria-label="t('min_surface')"
        :class="FIELD"
        data-filter="minSurface"
        @change="emit('update', { minSurface: surfaceOf(value($event)) })"
      >
        <option value="">{{ t('any_surface') }}</option>
        <option
          v-for="surface in surfaces"
          :key="surface"
          :value="surface"
        >
          {{ t('min_surface_option', { surface: n(surface, 'square-meter') }) }}
        </option>
      </select>
    </div>

    <div
      v-if="filters.near"
      class="flex items-center gap-2"
    >
      <span
        class="flex h-10 items-center gap-1.5 rounded-2xl bg-lime-50 px-3 text-sm font-medium text-lime-800"
      >
        <IconMapPin class="size-4" />
        {{ isPointShared ? t('around_point') : t('around_me') }}
      </span>
      <select
        :value="filters.radius"
        :aria-label="t('radius')"
        :class="[FIELD, 'w-auto']"
        data-filter="radius"
        @change="emit('update', { radius: Number(value($event)) })"
      >
        <option
          v-for="radius in radii"
          :key="radius"
          :value="radius"
        >
          {{ t('radius_option', { radius }) }}
        </option>
      </select>
      <button
        type="button"
        class="flex size-10 items-center justify-center rounded-full text-on-surface/60 hover:bg-on-surface/5"
        :aria-label="t('clear_location')"
        data-clear-location
        @click="emit('update', { near: undefined })"
      >
        <span
          aria-hidden="true"
          class="text-lg leading-none"
          >×</span
        >
      </button>
    </div>
    <button
      v-if="!filters.near || isPointShared"
      type="button"
      :class="[FIELD, 'flex items-center gap-1.5 self-start']"
      :disabled="locating"
      data-locate
      @click="emit('locate')"
    >
      <IconMapPin class="size-4" />
      {{ locating ? t('locating') : t('around_me') }}
    </button>
    <p
      v-if="locationError"
      role="alert"
      class="text-sm text-negative"
    >
      {{ locationError }}
    </p>
  </div>
</template>

<script lang="ts" setup>
import { computed } from 'vue';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import IconMapPin from '@lychen/vue-icons/IconMapPin.vue';
import { useAreaProposalLabels } from '../../i18n/useAreaProposalLabels';
import { AREA_TYPE, type AreaType } from '../../immutable/areaType';
import { MESSAGES, TRANSLATION_KEY } from './i18n';
import {
  MIN_SURFACES,
  SEARCH_RADII_KM,
  type LandProposalSearchFilters,
} from './landProposalFilters';

/**
 * A search's filters on the proposals' details: kind of space, smallest surface, and a search
 * around a point. It knows no API nor URL: it emits the change, and asks the screen to `locate`
 * the person, who says where they are (`near`) or why not (`locationError`).
 */
const props = defineProps<{
  filters: LandProposalSearchFilters;
  /** The screen is finding where the person is. */
  locating?: boolean;
  /** Why it could not, already worded. */
  locationError?: string;
  /** `near` is not known to be where the person is: it came with a link, say. */
  isPointShared?: boolean;
}>();

const emit = defineEmits<{
  update: [changes: Partial<LandProposalSearchFilters>];
  locate: [];
}>();

const FIELD =
  'bg-surface-container-low border-on-surface/10 h-10 w-full min-w-0 rounded-2xl border px-3 text-sm';
const AREA_TYPES = Object.values(AREA_TYPE);

const { t, n } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });
const { areaTypeLabel } = useAreaProposalLabels();

// A shared link may carry a surface or a radius the lists do not offer: keep it visible.
const surfaces = computed(() => withValue(MIN_SURFACES, props.filters.minSurface));
const radii = computed(() => withValue(SEARCH_RADII_KM, props.filters.radius));

function withValue(values: readonly number[], value: number | undefined): number[] {
  return value === undefined || values.includes(value)
    ? [...values]
    : [...values, value].sort((a, b) => a - b);
}

function value(event: Event): string {
  return (event.target as HTMLSelectElement).value;
}

function areaTypeOf(chosen: string): AreaType | undefined {
  return AREA_TYPES.find((type) => type === chosen);
}

function surfaceOf(chosen: string): number | undefined {
  return chosen === '' ? undefined : Number(chosen);
}
</script>
