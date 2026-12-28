import type { ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';

/** Where a mushroom log stands in its life. */
export const MUSHROOM_LOG_STATE = {
  Prepared: 'prepared',
  Incubating: 'incubating',
  Fruiting: 'fruiting',
  Retired: 'retired',
} as const;

export type MushroomLogState = ObjectValues<typeof MUSHROOM_LOG_STATE>;
