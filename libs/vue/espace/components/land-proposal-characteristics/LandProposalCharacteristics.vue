<template>
  <section
    v-if="facts.length || amenities.length"
    class="flex flex-col gap-3"
  >
    <h2 class="font-semibold">{{ t('title') }}</h2>
    <dl
      v-if="facts.length"
      class="grid grid-cols-2 gap-2"
    >
      <div
        v-for="fact in facts"
        :key="fact.key"
        class="flex flex-col gap-1 rounded-xl bg-surface-container p-3"
        :data-fact="fact.key"
      >
        <dt class="text-xs text-on-surface/60">{{ fact.label }}</dt>
        <dd class="text-sm font-medium">{{ fact.value }}</dd>
      </div>
    </dl>
    <ul
      v-if="amenities.length"
      class="flex flex-col gap-1.5"
      :aria-label="t('amenities')"
    >
      <li
        v-for="amenity in amenities"
        :key="amenity.key"
        class="flex items-center gap-2 text-sm"
        :class="amenity.offered ? '' : 'text-on-surface/50'"
        :data-amenity="amenity.key"
        :data-offered="amenity.offered"
      >
        <IconCheck
          v-if="amenity.offered"
          class="size-4 shrink-0 text-lime-700 dark:text-lime-200"
        />
        <span
          v-else
          class="size-4 shrink-0 text-center"
          aria-hidden="true"
          >–</span
        >
        {{ amenity.label }}
      </li>
    </ul>
  </section>
</template>

<script lang="ts" setup>
import { computed } from 'vue';
import type { AreaProposal } from '@lychen/typescript-front-model-business/area/AreaProposal';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import IconCheck from '@lychen/vue-icons/IconCheck.vue';
import { useAreaProposalLabels } from '../../composables/use-area-proposal-labels/useAreaProposalLabels';
import { MESSAGES, TRANSLATION_KEY } from './i18n';

/**
 * What a proposal is and offers: its kind, sun, soil, what its owner expects in return, when it
 * is available, and its amenities, offered or not. Only what it says shows, and nothing at all
 * when it says none of it.
 */
const props = defineProps<{
  proposal: Pick<
    AreaProposal,
    | 'areaType'
    | 'sunExposure'
    | 'soilType'
    | 'compensation'
    | 'availableFrom'
    | 'availableUntil'
    | 'waterAccess'
    | 'toolsAvailable'
    | 'storageAvailable'
    | 'accessibleForReducedMobility'
  >;
}>();

const { t, d } = useI18nExtended({ messages: MESSAGES, rootKey: TRANSLATION_KEY, prefixed: true });
const { areaTypeLabel, sunExposureLabel, soilTypeLabel, compensationLabel } =
  useAreaProposalLabels();

/** A calendar day, `YYYY-MM-DD`, in the person's language, without a time zone to shift it. */
function day(value: string): string {
  const [year, month, date] = value.split('-').map(Number);
  return d(new Date(year ?? 0, (month ?? 1) - 1, date ?? 1), 'short');
}

const availability = computed(() => {
  const { availableFrom: from, availableUntil: until } = props.proposal;
  if (from && until) {
    return t('available_between', { from: day(from), until: day(until) });
  }
  if (from) {
    return t('available_from', { from: day(from) });
  }
  return until ? t('available_until', { until: day(until) }) : '';
});

const facts = computed(() =>
  [
    { key: 'area_type', value: areaTypeLabel(props.proposal.areaType) },
    { key: 'sun_exposure', value: sunExposureLabel(props.proposal.sunExposure) },
    { key: 'soil_type', value: soilTypeLabel(props.proposal.soilType) },
    { key: 'compensation', value: compensationLabel(props.proposal.compensation) },
    { key: 'availability', value: availability.value },
  ]
    .filter((fact) => fact.value !== '')
    .map((fact) => ({ ...fact, label: t(fact.key) })),
);

const AMENITIES = [
  ['water_access', 'waterAccess'],
  ['tools_available', 'toolsAvailable'],
  ['storage_available', 'storageAvailable'],
  ['accessible_for_reduced_mobility', 'accessibleForReducedMobility'],
] as const;

const amenities = computed(() =>
  AMENITIES.flatMap(([key, field]) => {
    const offered = props.proposal[field];
    return offered === undefined
      ? []
      : [{ key, offered, label: t(`${key}.${offered ? 'yes' : 'no'}`) }];
  }),
);
</script>
