import { type ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';

/** Where an invitation stands: waiting for the invitee, then accepted or refused. */
export const LAND_MEMBER_INVITATION_STATE = {
  Pending: 'pending',
  Accepted: 'accepted',
  Refused: 'refused',
} as const;

export type LandMemberInvitationState = ObjectValues<typeof LAND_MEMBER_INVITATION_STATE>;
