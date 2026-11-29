import { type ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';
import type { WithRequired } from '../WithRequired';
import type { Harvest } from './Harvest';
import type { Inoculation } from './Inoculation';
import type { JournalEntry } from './JournalEntry';

/** What a line of a log's timeline is: the three things that happen to a log. */
export const MUSHROOM_LOG_TIMELINE_ITEM_TYPE = {
  Inoculation: 'inoculation',
  /** Any kind of journal entry, the API's `state_change` ones included (see its `kind`). */
  JournalEntry: 'journal_entry',
  Harvest: 'harvest',
} as const;

export type MushroomLogTimelineItemType = ObjectValues<typeof MUSHROOM_LOG_TIMELINE_ITEM_TYPE>;

type TimelineInoculation = WithRequired<Inoculation, 'id' | 'inoculatedAt'>;
type TimelineJournalEntry = WithRequired<JournalEntry, 'id' | 'occurredAt'>;
type TimelineHarvest = WithRequired<Harvest, 'id' | 'harvestedAt'>;

/** What a log's timeline is made of: items with their `id` and their date. */
export interface MushroomLogTimelineSources {
  /** One per log in v0. */
  inoculation?: TimelineInoculation;
  journalEntries?: readonly TimelineJournalEntry[];
  harvests?: readonly TimelineHarvest[];
}

interface TimelineItemBase {
  /** Unique within a timeline, to key a list on: the type and the item's id. */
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
 * harvests, each in the order given. The sources are not modified.
 */
export function buildMushroomLogTimeline(
  sources: MushroomLogTimelineSources,
): MushroomLogTimelineItem[] {
  const items: MushroomLogTimelineItem[] = [];

  if (sources.inoculation) {
    const { inoculation } = sources;
    items.push({
      type: MUSHROOM_LOG_TIMELINE_ITEM_TYPE.Inoculation,
      key: `${MUSHROOM_LOG_TIMELINE_ITEM_TYPE.Inoculation}:${inoculation.id}`,
      date: inoculation.inoculatedAt,
      inoculation,
    });
  }

  for (const journalEntry of sources.journalEntries ?? []) {
    items.push({
      type: MUSHROOM_LOG_TIMELINE_ITEM_TYPE.JournalEntry,
      key: `${MUSHROOM_LOG_TIMELINE_ITEM_TYPE.JournalEntry}:${journalEntry.id}`,
      date: journalEntry.occurredAt,
      journalEntry,
    });
  }

  for (const harvest of sources.harvests ?? []) {
    items.push({
      type: MUSHROOM_LOG_TIMELINE_ITEM_TYPE.Harvest,
      key: `${MUSHROOM_LOG_TIMELINE_ITEM_TYPE.Harvest}:${harvest.id}`,
      date: harvest.harvestedAt,
      harvest,
    });
  }

  return items.sort((a, b) => b.date.getTime() - a.date.getTime());
}
