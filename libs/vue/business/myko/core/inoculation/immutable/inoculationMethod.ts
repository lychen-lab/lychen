import type { ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';

/** How the mushroom was put in the log. */
export const INOCULATION_METHOD = {
  Dowels: 'dowels',
  Sawdust: 'sawdust',
  Other: 'other',
} as const;

export type InoculationMethod = ObjectValues<typeof INOCULATION_METHOD>;
