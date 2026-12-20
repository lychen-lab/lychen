import type { AreaRequestState } from './AreaRequest';

/**
 * How many area requests stand in each state, among those a list's filters select: the counts of
 * its tabs. Every field is optional: an endpoint says which ones it gives, a component which ones
 * it needs (`WithRequired`).
 */
export interface AreaRequestStateCounts {
  /** Every state the front knows, 0 for a state no request stands in. */
  byState?: Record<AreaRequestState, number>;
  /** Every request, whatever its state, one the front does not know yet included. */
  total?: number;
}
