import { describe, expect, it } from 'vitest';

import { JOURNAL_ENTRY_KIND } from './JournalEntry';
import { MUSHROOM_LOG_TIMELINE_ITEM_TYPE, buildMushroomLogTimeline } from './MushroomLogTimeline';

// Months are 0-based in Date: new Date(2026, 2, 12) is 12 March 2026, in local time.
const inoculation = { id: 'ino-1', inoculatedAt: new Date(2026, 2, 12) };
const soaking = {
  id: 'j-1',
  kind: JOURNAL_ENTRY_KIND.Soaking,
  occurredAt: new Date(2026, 4, 2, 9, 30),
};
const stateChange = {
  id: 'j-2',
  kind: JOURNAL_ENTRY_KIND.StateChange,
  occurredAt: new Date(2026, 2, 12, 18, 0),
};
const harvest = { id: 'h-1', harvestedAt: new Date(2026, 4, 20), weightGrams: 850 };

describe('buildMushroomLogTimeline', () => {
  it('merges the three sources, the most recent first, each item under its type', () => {
    const timeline = buildMushroomLogTimeline({
      inoculation,
      journalEntries: [stateChange, soaking],
      harvests: [harvest],
    });

    expect(timeline.map(({ key, type }) => [key, type])).toEqual([
      ['harvest:h-1', MUSHROOM_LOG_TIMELINE_ITEM_TYPE.Harvest],
      ['journal_entry:j-1', MUSHROOM_LOG_TIMELINE_ITEM_TYPE.JournalEntry],
      ['journal_entry:j-2', MUSHROOM_LOG_TIMELINE_ITEM_TYPE.JournalEntry],
      ['inoculation:ino-1', MUSHROOM_LOG_TIMELINE_ITEM_TYPE.Inoculation],
    ]);
    expect(timeline[0]).toMatchObject({ date: harvest.harvestedAt, harvest });
  });

  it('is empty for a log with nothing yet', () => {
    expect(buildMushroomLogTimeline({})).toEqual([]);
  });

  it('does not modify its sources', () => {
    const journalEntries = [stateChange, soaking];

    buildMushroomLogTimeline({ inoculation, journalEntries, harvests: [harvest] });

    expect(journalEntries).toEqual([stateChange, soaking]);
  });
});
