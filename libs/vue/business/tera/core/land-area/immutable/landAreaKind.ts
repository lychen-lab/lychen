import type { ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';

/** How an area is grown: in the ground itself, or above it (tubs, pots, hydroponics…). */
export const LAND_AREA_KIND = {
  OpenSoil: 'open_soil',
  SoilLess: 'soil_less',
} as const;

export type LandAreaKind = ObjectValues<typeof LAND_AREA_KIND>;
