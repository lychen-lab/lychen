import { readApiStatus } from '@lychen/typescript-api-client/readApiStatus';
import type { QueryClient } from '@tanstack/vue-query';
import { areaRequestKeys } from './queryKeys';

/**
 * What a change of one request makes stale: the request, and every list, which holds the
 * infinite lists and the counts by state (`areaRequestKeys.stateCounts`) under `lists()`.
 */
export function refetchChanged(queryClient: QueryClient, uuid: string): Promise<unknown> {
  return Promise.all([
    queryClient.invalidateQueries({ queryKey: areaRequestKeys.detail(uuid) }),
    queryClient.invalidateQueries({ queryKey: areaRequestKeys.lists() }),
  ]);
}

/**
 * A 409 says the request is no longer where the screen thought it was (someone submitted,
 * approved or archived it meanwhile): refetch it, so that the screen shows where it stands. The
 * error still reaches the caller, which reads it with `readApiStatus`.
 */
export function refetchOnConflict(
  queryClient: QueryClient,
  error: unknown,
  uuid: string,
): Promise<unknown> | undefined {
  return readApiStatus(error) === 409 ? refetchChanged(queryClient, uuid) : undefined;
}
