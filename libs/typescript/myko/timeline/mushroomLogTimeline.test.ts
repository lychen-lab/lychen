import { describe, expect, it } from 'vitest';

import { MUSHROOM_LOG_TIMELINE_ITEM_TYPE, buildMushroomLogTimeline } from './mushroomLogTimeline';

const inoculation = { uuid: 'ino-1', inoculatedAt: '2026-03-12' };
const soaking = {
  uuid: 'j-1',
  kind: 'soaking',
  occurredAt: '2026-05-02T09:30:00+02:00',
};
const stateChange = {
  uuid: 'j-2',
  kind: 'state_change',
  occurredAt: '2026-03-12T18:00:00+01:00',
};
const harvest = { uuid: 'h-1', harvestedAt: '2026-05-20', weightGrams: 850 };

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
    expect(timeline[0]).toMatchObject({ date: new Date(2026, 4, 20), harvest });
  });

  it('leaves out what has no date', () => {
    expect(buildMushroomLogTimeline({ harvests: [{ uuid: 'h-2', weightGrams: 300 }] })).toEqual([]);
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
