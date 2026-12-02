import {
  MUSHROOM_LOG_STATE,
  type MushroomLog,
  type MushroomLogState,
} from '@lychen/typescript-front-model-business/mushroom/MushroomLog';

/** How many logs are in each state: every state is there, with 0 for none. */
export function countByState(logs: Pick<MushroomLog, 'state'>[]): Record<MushroomLogState, number> {
  const counts = Object.fromEntries(
    Object.values(MUSHROOM_LOG_STATE).map((state) => [state, 0]),
  ) as Record<MushroomLogState, number>;

  for (const { state } of logs) {
    // A state this front does not know (a newer API) is not counted.
    if (state) {
      counts[state] += 1;
    }
  }

  return counts;
}
