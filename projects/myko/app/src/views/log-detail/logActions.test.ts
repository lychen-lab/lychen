import { MUSHROOM_LOG_STATE } from '@lychen/typescript-front-model-business/mushroom/MushroomLog';
import { describe, expect, it } from 'vitest';
import { logActionsFor } from './logActions';

describe('logActionsFor', () => {
  it.each([
    [MUSHROOM_LOG_STATE.Prepared, ['inoculate', 'journal', 'retire']],
    [MUSHROOM_LOG_STATE.Incubating, ['harvest', 'journal', 'start_fruiting', 'retire']],
    [MUSHROOM_LOG_STATE.Fruiting, ['harvest', 'journal', 'retire']],
    [MUSHROOM_LOG_STATE.Retired, ['journal']],
  ])('a %s log can %j', (state, actions) => {
    expect(logActionsFor(state)).toStrictEqual(actions);
  });

  it('offers nothing while the state is unknown', () => {
    expect(logActionsFor(undefined)).toStrictEqual([]);
  });
});
