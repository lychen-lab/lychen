import { type ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';

/**
 * Where a contact stands: asked for, then accepted or declined by the proposal's owner, withdrawn
 * by the requester, agreed, or expired unanswered.
 */
export const AREA_MATCH_STATE = {
  Requested: 'requested',
  Accepted: 'accepted',
  Declined: 'declined',
  Cancelled: 'cancelled',
  Expired: 'expired',
  Agreed: 'agreed',
} as const;

export type AreaMatchState = ObjectValues<typeof AREA_MATCH_STATE>;
