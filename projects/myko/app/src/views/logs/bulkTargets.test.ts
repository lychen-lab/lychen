import { MUSHROOM_LOG_STATE } from '@lychen/vue-business-myko-core/mushroom-log/immutable/mushroomLogState';
import { describe, expect, it } from 'vitest';
import { BULK_ACTION, bulkTargets } from './bulkTargets';

const prepared = { label: 'B-001', state: MUSHROOM_LOG_STATE.Prepared };
const incubating = { label: 'B-002', state: MUSHROOM_LOG_STATE.Incubating };
const retired = { label: 'B-003', state: MUSHROOM_LOG_STATE.Retired };
const unknown = { label: 'B-004', state: undefined };
const selection = [prepared, incubating, retired, unknown];

describe('bulkTargets', () => {
  it('gives a journal entry to every selected log', () => {
    expect(bulkTargets(BULK_ACTION.Journal, selection)).toStrictEqual({
      targets: selection,
      ignored: [],
    });
  });

  it('inoculates the prepared logs only, and says which ones it leaves out', () => {
    expect(bulkTargets(BULK_ACTION.Inoculate, selection)).toStrictEqual({
      targets: [prepared],
      ignored: [incubating, retired, unknown],
    });
  });

  it('reaches nothing when nothing is selected', () => {
    expect(bulkTargets(BULK_ACTION.Inoculate, [])).toStrictEqual({ targets: [], ignored: [] });
  });
});
