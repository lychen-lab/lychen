import type { ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';

/** Where a land proposal stands, from its draft to its archive. */
export const LAND_PROPOSAL_STATE = {
  Draft: 'draft',
  Published: 'published',
  Archived: 'archived',
} as const;

export type LandProposalState = ObjectValues<typeof LAND_PROPOSAL_STATE>;
