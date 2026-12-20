import { type ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';
import type { PersonName } from '../person/PersonName';
import type { AreaProposal } from './AreaProposal';
import type { AreaRequest } from './AreaRequest';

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

/** The user's side of a contact. */
export const AREA_MATCH_ROLE = {
  /** The proposal's owner, who answers. */
  Owner: 'owner',
  /** The person looking for a space, who asked. */
  Requester: 'requester',
} as const;

export type AreaMatchRole = ObjectValues<typeof AREA_MATCH_ROLE>;

/** What a contact says of the proposal it is about. */
export type AreaMatchProposal = Pick<AreaProposal, 'id' | 'title' | 'city'>;

/**
 * A contact (mise en relation) between a person looking for a space and a published proposal's
 * owner, and the conversation it opens once accepted. Every field is optional: an endpoint says
 * which ones it gives, a component which ones it needs (`WithRequired`).
 */
export interface AreaMatch {
  id?: string;
  /** Undefined for a state this front does not know yet. */
  state?: AreaMatchState;
  proposal?: AreaMatchProposal;
  /** The requester's request it answers, if they tied it to one. */
  requestId?: AreaRequest['id'];
  /** The requester's first words, which the owner reads before answering. */
  introduction?: string;
  requester?: PersonName;
  owner?: PersonName;
  /** The user's side; undefined in a live update, which reaches both parties. */
  myRole?: AreaMatchRole;
  /** How many of the other party's messages the user has not read. */
  unreadMessages?: number;
  /** A preview of the latest message. */
  lastMessage?: string;
  lastMessageAt?: Date;
  /** Unanswered by then, the request expires. */
  respondBy?: Date;
  answeredAt?: Date;
  endedAt?: Date;
  createdAt?: Date;
}

/** What the contact form gives. */
export interface AreaMatchCreateInput {
  proposalId: NonNullable<AreaMatchProposal['id']>;
  /** One of the requester's own open requests. */
  requestId?: AreaMatch['requestId'];
  introduction: NonNullable<AreaMatch['introduction']>;
}
