import type { ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';

/** The kind of space a proposal offers, or a request looks for. */
export const AREA_TYPE = {
  Garden: 'garden',
  Field: 'field',
  Orchard: 'orchard',
  Cellar: 'cellar',
  Greenhouse: 'greenhouse',
  Rooftop: 'rooftop',
  Other: 'other',
} as const;

export type AreaType = ObjectValues<typeof AREA_TYPE>;
