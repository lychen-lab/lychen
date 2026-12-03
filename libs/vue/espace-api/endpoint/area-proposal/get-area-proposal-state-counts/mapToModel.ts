import type { ApiAreaProposalsplaceCountsGetResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { required } from '@lychen/typescript-api-mapping/mapping';
import {
  AREA_PROPOSAL_STATE,
  type AreaProposalState,
} from '@lychen/typescript-front-model-business/area/AreaProposal';
import type { AreaProposalStateCounts } from '@lychen/typescript-front-model-business/area/AreaProposalStateCounts';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of the counts this endpoint always gives. */
export type Model = WithRequired<AreaProposalStateCounts, 'byState' | 'total'>;

/**
 * The counts this endpoint returns, as the front's model. The API counts its workflow's places,
 * only those a proposal stands in: the front knows a state, and gives the others 0.
 */
export function mapToModel(data: ApiAreaProposalsplaceCountsGetResponse): Model {
  const counts = data.counts ?? {};

  return {
    byState: {
      [AREA_PROPOSAL_STATE.Draft]: countOf(counts, AREA_PROPOSAL_STATE.Draft),
      [AREA_PROPOSAL_STATE.Verification]: countOf(counts, AREA_PROPOSAL_STATE.Verification),
      [AREA_PROPOSAL_STATE.Published]: countOf(counts, AREA_PROPOSAL_STATE.Published),
      [AREA_PROPOSAL_STATE.Archived]: countOf(counts, AREA_PROPOSAL_STATE.Archived),
    },
    total: required(data.total, 'area proposal counts total'),
  };
}

function countOf(counts: Readonly<Record<string, number>>, state: AreaProposalState): number {
  return counts[state] ?? 0;
}
