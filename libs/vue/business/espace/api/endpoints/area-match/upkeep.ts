import { readApiStatus } from '@lychen/typescript-api-client/readApiStatus';
import type { ApiAreaMatchesUuidGetResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { QueryClient } from '@tanstack/vue-query';
import { areaMatchKeys } from './queryKeys';

/**
 * A contact the API just answered with: it is the contact as a GET now gives it, so cache it,
 * and refetch the lists (its place, its preview, the counts of unread messages).
 */
export function cacheChanged(
  queryClient: QueryClient,
  match: ApiAreaMatchesUuidGetResponse,
): Promise<unknown> {
  queryClient.setQueryData(areaMatchKeys.detail(match.uuid), match);
  return queryClient.invalidateQueries({ queryKey: areaMatchKeys.lists() });
}

/**
 * A 404 or a 409 says the contact is no longer where the screen thought it was (the other party
 * answered or withdrew meanwhile): refetch it and the lists. The error still reaches the caller.
 */
export function refetchOnConflict(
  queryClient: QueryClient,
  error: unknown,
  uuid: string,
): Promise<unknown> | undefined {
  const status = readApiStatus(error);
  return status === 404 || status === 409
    ? Promise.all([
        queryClient.invalidateQueries({ queryKey: areaMatchKeys.detail(uuid), exact: true }),
        queryClient.invalidateQueries({ queryKey: areaMatchKeys.lists() }),
      ])
    : undefined;
}
