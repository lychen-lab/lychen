import type { QueryClient } from '@tanstack/vue-query';
import { refetchChanged } from '../area-proposal/upkeep';

/**
 * What a change of a proposal's photos makes stale: the proposal, which shows its ready photos,
 * and the lists, which show its cover. A pending photo shows nowhere: adding one changes nothing.
 */
export function refetchProposal(queryClient: QueryClient, proposalUuid: string): Promise<unknown> {
  return refetchChanged(queryClient, proposalUuid);
}
