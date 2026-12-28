import type { ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';

/** Where a land request stands, from its draft to its archive. */
export const LAND_REQUEST_STATE = {
  Draft: 'draft',
  Published: 'published',
  Archived: 'archived',
} as const;

export type LandRequestState = ObjectValues<typeof LAND_REQUEST_STATE>;
