<template>
  <ol class="flex flex-col divide-y divide-current/10 rounded-xl bg-surface-container">
    <li
      v-for="line in lines"
      :key="line.key"
      class="flex gap-3 px-4 py-3"
    >
      <span
        class="flex size-9 shrink-0 items-center justify-center rounded-full bg-surface text-on-surface/70"
      >
        <MushroomLogTimelineIcon
          :item="line.item"
          class="size-4"
        />
      </span>
      <div class="flex min-w-0 flex-1 flex-col gap-0.5">
        <span class="font-medium">{{ line.title }}</span>
        <time
          :datetime="line.day"
          class="text-sm text-on-surface/70"
        >
          {{ line.when }}
        </time>
        <p
          v-for="(text, index) in line.texts"
          :key="index"
          class="text-sm wrap-break-word whitespace-pre-line"
        >
          {{ text }}
        </p>
      </div>
    </li>
  </ol>
</template>

<script lang="ts" setup>
import { computed } from 'vue';

import {
  MUSHROOM_LOG_TIMELINE_ITEM_TYPE,
  type MushroomLogTimelineItem,
} from '@lychen/typescript-myko/timeline/mushroomLogTimeline';
import { toDayInputValue } from '@lychen/typescript-myko/form/dayInput';
import { formatHarvestWeight } from '@lychen/typescript-myko/harvest/formatHarvestWeight';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';
import MushroomLogTimelineIcon from '@lychen/vue-business-myko-core/mushroom-log/components/timeline-icon/MushroomLogTimelineIcon.vue';
import { useMushroomLabels } from '@lychen/vue-business-myko-core/mushroom-log/i18n/useMushroomLabels';

import { MESSAGES, TRANSLATION_KEY } from './i18n';
import { journalEntryText } from './journalEntryText';
import { formatRelativeDay } from './relativeDay';

/** A log's timeline, the most recent first, as `useMushroomLogTimeline` gives it. */
const props = defineProps<{ items: MushroomLogTimelineItem[] }>();

const { t, d, n, locale } = useI18nExtended({
  messages: MESSAGES,
  rootKey: TRANSLATION_KEY,
  prefixed: true,
});
const { mushroomLogStateLabel, journalEntryKindLabel, inoculationMethodLabel } =
  useMushroomLabels();

function describeItem(item: MushroomLogTimelineItem): {
  title: string;
  texts: (string | null | undefined)[];
} {
  switch (item.type) {
    case MUSHROOM_LOG_TIMELINE_ITEM_TYPE.Inoculation: {
      const { method, quantity, notes } = item.inoculation;
      const how = [
        inoculationMethodLabel(method),
        quantity == null ? '' : t('quantity', { quantity: n(quantity) }),
      ];
      return { title: t('inoculation'), texts: [how.filter(Boolean).join(' · '), notes] };
    }
    case MUSHROOM_LOG_TIMELINE_ITEM_TYPE.JournalEntry:
      return {
        title: journalEntryKindLabel(item.journalEntry.kind) || t('journal_entry'),
        texts: [journalEntryText(item.journalEntry, mushroomLogStateLabel)],
      };
    case MUSHROOM_LOG_TIMELINE_ITEM_TYPE.Harvest:
      return {
        title: t('harvest_weight', {
          weight: formatHarvestWeight(item.harvest.weightGrams ?? 0, locale.value),
        }),
        texts: [item.harvest.notes],
      };
  }
}

const lines = computed(() => {
  // Once per render of the list: "today" does not move while it is on screen.
  const now = new Date();

  return props.items.map((item) => {
    const { title, texts } = describeItem(item);
    return {
      key: item.key,
      item,
      title,
      // "il y a 3 jours · 17 mai 2026", with the time for a journal entry, which has one.
      when: `${formatRelativeDay(item.date, now, locale.value)} · ${d(
        item.date,
        item.type === MUSHROOM_LOG_TIMELINE_ITEM_TYPE.JournalEntry ? 'long' : 'short',
      )}`,
      day: toDayInputValue(item.date),
      texts: texts.filter((text): text is string => Boolean(text)),
    };
  });
});
</script>
