import { MUSHROOM_LOG_STATE } from '@lychen/typescript-front-model-business/mushroom/MushroomLog';
import { describe, expect, it } from 'vitest';
import { LOG_ACTION, logActionsFor } from './logActions';

describe('logActionsFor', () => {
  it.each([
    [MUSHROOM_LOG_STATE.Prepared, ['inoculate', 'journal', 'retire']],
    [MUSHROOM_LOG_STATE.Incubating, ['harvest', 'journal', 'start_fruiting', 'retire']],
    [MUSHROOM_LOG_STATE.Fruiting, ['harvest', 'journal', 'retire']],
    [MUSHROOM_LOG_STATE.Retired, ['journal']],
  ])('a %s log can %j', (state, actions) => {
    expect(logActionsFor(state)).toStrictEqual(actions);
  });

  it('weighs a harvest only on an incubating or fruiting log', () => {
    expect(logActionsFor(MUSHROOM_LOG_STATE.Prepared)).not.toContain(LOG_ACTION.Harvest);
    expect(logActionsFor(MUSHROOM_LOG_STATE.Retired)).not.toContain(LOG_ACTION.Harvest);
  });

  it('offers nothing while the state is unknown', () => {
    expect(logActionsFor(undefined)).toStrictEqual([]);
  });
});
