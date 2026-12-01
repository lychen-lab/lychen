<template>
  <Syringe
    v-if="item.type === MUSHROOM_LOG_TIMELINE_ITEM_TYPE.Inoculation"
    aria-hidden="true"
  />
  <Weight
    v-else-if="item.type === MUSHROOM_LOG_TIMELINE_ITEM_TYPE.Harvest"
    aria-hidden="true"
  />
  <JournalEntryKindIcon
    v-else
    :kind="item.journalEntry.kind ?? JOURNAL_ENTRY_KIND.Other"
  />
</template>

<script lang="ts" setup>
import { Syringe, Weight } from '@lucide/vue';

import { JOURNAL_ENTRY_KIND } from '@lychen/typescript-front-model-business/mushroom/JournalEntry';
import {
  MUSHROOM_LOG_TIMELINE_ITEM_TYPE,
  type MushroomLogTimelineItem,
} from '@lychen/typescript-front-model-business/mushroom/MushroomLogTimeline';

import JournalEntryKindIcon from '../journal-entry-kind-icon/JournalEntryKindIcon.vue';

/**
 * The icon of a line of a log's timeline: its type, or for a journal entry its kind. Decorative
 * (the line says what it is), so hidden from screen readers.
 */
defineProps<{ item: MushroomLogTimelineItem }>();
</script>
