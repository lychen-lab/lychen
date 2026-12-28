import type { ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';

/** Where a proposal stands, from its draft to its publication. */
export const AREA_PROPOSAL_STATE = {
  Draft: 'draft',
  Verification: 'verification',
  Published: 'published',
  Archived: 'archived',
} as const;

export type AreaProposalState = ObjectValues<typeof AREA_PROPOSAL_STATE>;
