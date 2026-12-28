import type { ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';

/** What its owner expects in return. */
export const COMPENSATION = {
  Free: 'free',
  HarvestSharing: 'harvest_sharing',
  Maintenance: 'maintenance',
} as const;

export type Compensation = ObjectValues<typeof COMPENSATION>;
