import type { ApiAreaMatchesUuidagreePatchResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaRequestKeys } from '../../area-request/queryKeys';
import { cacheChanged, refetchOnConflict } from '../upkeep';

/**
 * Confirms the agreement of an accepted contact the user asked for, `PATCH
 * /api/area_matches/{uuid}/agree`, given its uuid, and resolves with it, now agreed; the request
 * it answers is archived. The requester only: the owner gets a 404. A contact no longer in a place
 * that allows it is a 409. By default, it then caches the answer and refetches the lists; after a
 * 404 or a 409, it refetches both.
 */
export function useAgreeAreaMatch(
  options: ApiMutationOptions<ApiAreaMatchesUuidagreePatchResponse, string> = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (match) =>
      Promise.all([
        cacheChanged(queryClient, match),
        // The agreement archives the request it answers.
        match.requestId
          ? queryClient.invalidateQueries({ queryKey: areaRequestKeys.detail(match.requestId) })
          : undefined,
        match.requestId
          ? queryClient.invalidateQueries({ queryKey: areaRequestKeys.lists() })
          : undefined,
      ]),
    onError: (error, uuid) => refetchOnConflict(queryClient, error, uuid),
    ...options,
    async mutationFn(uuid: string) {
      const { data } = await api.apiAreaMatchesUuidagreePatch({
        path: { uuid },
        throwOnError: true,
      });
      return data;
    },
  });
}
