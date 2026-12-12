import { type ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';
import type { Land } from './Land';
import type { LandInteractionMode } from './LandInteractionMode';
import type { LandSharingCondition } from './LandSharingCondition';

/** Where a land proposal stands, from its draft to its archive. */
export const LAND_PROPOSAL_STATE = {
  Draft: 'draft',
  Published: 'published',
  Archived: 'archived',
} as const;

export type LandProposalState = ObjectValues<typeof LAND_PROPOSAL_STATE>;

/**
 * A land its owner offers to share. Every field is optional: an endpoint says which ones it
 * gives, a component which ones it needs (`WithRequired`).
 */
export interface LandProposal {
  id?: string;
  title?: string;
  /** Rich text, as the editor stores it. */
  description?: Record<string, unknown>;
  /** Undefined for a state this front does not know yet. */
  state?: LandProposalState;
  /** What a reader who is not a member may know of the land. */
  land?: Land;
  /** The city the land lies in. */
  city?: string;
  /** Undefined for a mode this front does not know yet. */
  preferredInteractionMode?: LandInteractionMode;
  /** A condition this front does not know yet is left out. */
  sharingConditions?: LandSharingCondition[];
  expirationDate?: Date;
  publishedAt?: Date;
  createdAt?: Date;
}
