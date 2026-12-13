import { type ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';
import type { WithRequired } from '../WithRequired';
import type { Land } from './Land';
import type { LandRole } from './LandRole';

/** Where an invitation stands: waiting for the invitee, then accepted or refused. */
export const LAND_MEMBER_INVITATION_STATE = {
  Pending: 'pending',
  Accepted: 'accepted',
  Refused: 'refused',
} as const;

export type LandMemberInvitationState = ObjectValues<typeof LAND_MEMBER_INVITATION_STATE>;

/**
 * An invitation to join a land, by email, with the roles the invitee will get. Every field is
 * optional: an endpoint says which ones it gives, a component which ones it needs
 * (`WithRequired`).
 */
export interface LandMemberInvitation {
  id?: string;
  email?: string;
  /** Undefined for a state this front does not know yet. */
  state?: LandMemberInvitationState;
  /** The land it invites to: its name too, for the invitee, who is not a member yet. */
  land?: Land;
  /** The roles the invitee will get. */
  landRoles?: WithRequired<LandRole, 'id'>[];
  acceptedAt?: Date;
  refusedAt?: Date;
  createdAt?: Date;
}

/** What the creation form gives, with the land it invites to. */
export interface LandMemberInvitationCreateInput {
  landId: NonNullable<Land['id']>;
  email: NonNullable<LandMemberInvitation['email']>;
  landRoleIds?: NonNullable<LandRole['id']>[];
}

/** The fields to change; those left out are kept. */
export type LandMemberInvitationUpdateInput = Pick<
  Partial<LandMemberInvitationCreateInput>,
  'landRoleIds'
>;
