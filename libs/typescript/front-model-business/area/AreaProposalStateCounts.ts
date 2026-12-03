import type { AreaProposalState } from './AreaProposal';

/**
 * How many area proposals stand in each state, among those a list's filters select: the counts
 * of its tabs. Every field is optional: an endpoint says which ones it gives, a component which
 * ones it needs (`WithRequired`).
 */
export interface AreaProposalStateCounts {
  /** Every state the front knows, 0 for a state no proposal stands in. */
  byState?: Record<AreaProposalState, number>;
  /** Every proposal, whatever its state, one the front does not know yet included. */
  total?: number;
}
