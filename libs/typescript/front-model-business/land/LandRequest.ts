import { type ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';
import type { LandInteractionMode } from './LandInteractionMode';
import type { LandSharingCondition } from './LandSharingCondition';

/** Where a land request stands, from its draft to its archive. */
export const LAND_REQUEST_STATE = {
  Draft: 'draft',
  Published: 'published',
  Archived: 'archived',
} as const;

export type LandRequestState = ObjectValues<typeof LAND_REQUEST_STATE>;

/**
 * A person looking for a land to garden. Every field is optional: an endpoint says which ones it
 * gives, a component which ones it needs (`WithRequired`).
 */
export interface LandRequest {
  id?: string;
  title?: string;
  /** Rich text, as the editor stores it. */
  message?: Record<string, unknown>;
  /** Undefined for a state this front does not know yet. */
  state?: LandRequestState;
  /** Undefined for a mode this front does not know yet. */
  preferredInteractionMode?: LandInteractionMode;
  /** A condition this front does not know yet is left out. */
  sharingConditions?: LandSharingCondition[];
  expirationDate?: Date;
  publishedAt?: Date;
  createdAt?: Date;
}
