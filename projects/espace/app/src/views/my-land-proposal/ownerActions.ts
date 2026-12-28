import { AREA_PROPOSAL_STATE } from '@lychen/vue-business-espace-core/area-proposal/immutable/areaProposalState';

/** The owner archives what is being checked or published (`area_proposal_publishing`). */
export function canArchiveIn(state: string | null | undefined): boolean {
  return state === AREA_PROPOSAL_STATE.Verification || state === AREA_PROPOSAL_STATE.Published;
}

/**
 * The owner deletes what no one else sees: a draft, or an archived proposal. What is being checked
 * or published is archived first, so that moderation and visitors never lose it unannounced.
 */
export function canDeleteIn(state: string | null | undefined): boolean {
  return state === AREA_PROPOSAL_STATE.Draft || state === AREA_PROPOSAL_STATE.Archived;
}
