import { type ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';

/** How an area is grown: in the ground itself, or above it (tubs, pots, hydroponics…). */
export const LAND_AREA_KIND = {
  OpenSoil: 'open_soil',
  SoilLess: 'soil_less',
} as const;

export type LandAreaKind = ObjectValues<typeof LAND_AREA_KIND>;

/** Whether an area is still grown. */
export const LAND_AREA_STATE = {
  Active: 'active',
  Archived: 'archived',
} as const;

export type LandAreaState = ObjectValues<typeof LAND_AREA_STATE>;

/**
 * An area of a land: a bed, a plot… Every field is optional: an endpoint says which ones it
 * gives, a component which ones it needs (`WithRequired`).
 */
export interface LandArea {
  id?: string;
  name?: string;
  description?: string;
  /** Undefined for a kind this front does not know yet. */
  kind?: LandAreaKind;
  /** Undefined for a state this front does not know yet. */
  state?: LandAreaState;
  landId?: string;
  /** The greenhouse it lies in, if any. */
  landGreenhouseId?: string;
  createdAt?: Date;
  updatedAt?: Date;
}
