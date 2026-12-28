import type { ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';

/** What its soil is mostly made of. */
export const SOIL_TYPE = {
  Clay: 'clay',
  Sandy: 'sandy',
  Loamy: 'loamy',
  Chalky: 'chalky',
  Stony: 'stony',
  Humus: 'humus',
} as const;

export type SoilType = ObjectValues<typeof SOIL_TYPE>;
