import type { ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';

/** Where a request stands, from its draft to its validation. */
export const AREA_REQUEST_STATE = {
  Draft: 'draft',
  PendingValidation: 'pending_validation',
  Active: 'active',
  Archived: 'archived',
} as const;

export type AreaRequestState = ObjectValues<typeof AREA_REQUEST_STATE>;
