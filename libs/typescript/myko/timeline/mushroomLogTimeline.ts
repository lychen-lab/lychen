import { type ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';

import { fromDayInputValue } from '../form/dayInput';

/** What a line of a log's timeline is: the three things that happen to a log. */
export const MUSHROOM_LOG_TIMELINE_ITEM_TYPE = {
  Inoculation: 'inoculation',
  /** Any kind of journal entry, the API's `state_change` ones included (see its `kind`). */
  JournalEntry: 'journal_entry',
  Harvest: 'harvest',
} as const;

export type MushroomLogTimelineItemType = ObjectValues<typeof MUSHROOM_LOG_TIMELINE_ITEM_TYPE>;

interface TimelineInoculation {
  uuid: string;
  /** A day, `2026-03-12`. */
  inoculatedAt?: string | null;
  method?: string | null;
  quantity?: number | null;
  notes?: string | null;
}

interface TimelineJournalEntry {
  uuid: string;
  /** A moment, with its offset. */
  occurredAt?: string | null;
  kind?: string | null;
  text?: string | null;
}

interface TimelineHarvest {
  uuid: string;
  /** A day, `2026-05-20`. */
  harvestedAt?: string | null;
  weightGrams?: number | null;
  notes?: string | null;
}

/** What a log's timeline is made of: items with their `uuid` and their date. */
export interface MushroomLogTimelineSources {
  /** One per log in v0. */
  inoculation?: TimelineInoculation;
  journalEntries?: readonly TimelineJournalEntry[];
  harvests?: readonly TimelineHarvest[];
}

interface TimelineItemBase {
  /** Unique within a timeline, to key a list on: the type and the item's uuid. */
  key: string;
  /** When it happened. */
  date: Date;
}

/**
 * A line of a log's timeline (spec: "chronologie : inoculation, journal, récoltes, changements
 * d'état, du plus récent au plus ancien"): the item itself, under a `type` to tell them apart.
 */
export type MushroomLogTimelineItem =
  | (TimelineItemBase & {
      type: typeof MUSHROOM_LOG_TIMELINE_ITEM_TYPE.Inoculation;
      inoculation: TimelineInoculation;
    })
  | (TimelineItemBase & {
      type: typeof MUSHROOM_LOG_TIMELINE_ITEM_TYPE.JournalEntry;
      journalEntry: TimelineJournalEntry;
    })
  | (TimelineItemBase & {
      type: typeof MUSHROOM_LOG_TIMELINE_ITEM_TYPE.Harvest;
      harvest: TimelineHarvest;
    });

/**
 * Merges a log's inoculation, journal entries and harvests into one list, from the most recent
 * to the oldest. Items of the same date come inoculation first, then journal entries, then
 * harvests, each in the order given. One without a date has no place in it, and is left out. The
 * sources are not modified.
 */
export function buildMushroomLogTimeline({
  inoculation,
  journalEntries = [],
  harvests = [],
}: MushroomLogTimelineSources): MushroomLogTimelineItem[] {
  const items: MushroomLogTimelineItem[] = [];

  const inoculatedAt = inoculation?.inoculatedAt && fromDayInputValue(inoculation.inoculatedAt);
  if (inoculation && inoculatedAt) {
    items.push({
      type: MUSHROOM_LOG_TIMELINE_ITEM_TYPE.Inoculation,
      key: `${MUSHROOM_LOG_TIMELINE_ITEM_TYPE.Inoculation}:${inoculation.uuid}`,
      date: inoculatedAt,
      inoculation,
    });
  }

  for (const journalEntry of journalEntries) {
    if (journalEntry.occurredAt) {
      items.push({
        type: MUSHROOM_LOG_TIMELINE_ITEM_TYPE.JournalEntry,
        key: `${MUSHROOM_LOG_TIMELINE_ITEM_TYPE.JournalEntry}:${journalEntry.uuid}`,
        date: new Date(journalEntry.occurredAt),
        journalEntry,
      });
    }
  }

  for (const harvest of harvests) {
    const harvestedAt = harvest.harvestedAt && fromDayInputValue(harvest.harvestedAt);
    if (harvestedAt) {
      items.push({
        type: MUSHROOM_LOG_TIMELINE_ITEM_TYPE.Harvest,
        key: `${MUSHROOM_LOG_TIMELINE_ITEM_TYPE.Harvest}:${harvest.uuid}`,
        date: harvestedAt,
        harvest,
      });
    }
  }

  return items.sort((a, b) => b.date.getTime() - a.date.getTime());
}
