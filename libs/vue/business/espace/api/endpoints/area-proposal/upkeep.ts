import { readApiStatus } from '@lychen/typescript-api-client/readApiStatus';
import type { QueryClient } from '@tanstack/vue-query';
import { areaProposalKeys } from './queryKeys';

/**
 * What a change of one proposal makes stale: the proposal, and every list, which holds the
 * infinite lists and the counts by state (`areaProposalKeys.stateCounts`) under `lists()`.
 */
export function refetchChanged(queryClient: QueryClient, uuid: string): Promise<unknown> {
  return Promise.all([
    queryClient.invalidateQueries({ queryKey: areaProposalKeys.detail(uuid) }),
    queryClient.invalidateQueries({ queryKey: areaProposalKeys.lists() }),
  ]);
}

/**
 * A 409 says the proposal is no longer where the screen thought it was (someone submitted,
 * published or archived it meanwhile): refetch it, so that the screen shows where it stands. The
 * error still reaches the caller, which reads it with `readApiStatus`.
 */
export function refetchOnConflict(
  queryClient: QueryClient,
  error: unknown,
  uuid: string,
): Promise<unknown> | undefined {
  return readApiStatus(error) === 409 ? refetchChanged(queryClient, uuid) : undefined;
}
