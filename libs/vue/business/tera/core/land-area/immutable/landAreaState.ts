import type { ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';

/** Whether an area is still grown. */
export const LAND_AREA_STATE = {
  Active: 'active',
  Archived: 'archived',
} as const;

export type LandAreaState = ObjectValues<typeof LAND_AREA_STATE>;
