import type { ApiAreaMatchesUuidacceptPatchResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { cacheChanged, refetchOnConflict } from '../upkeep';

/**
 * Accepts a contact request on one of the user's proposals, `PATCH
 * /api/area_matches/{uuid}/accept`, given its uuid, and resolves with it, now accepted: both
 * parties may then write. The proposal's owner only: the requester gets a 404. A contact no longer
 * in a place that allows it is a 409. By default, it then caches the answer and refetches the
 * lists; after a 404 or a 409, it refetches both.
 */
export function useAcceptAreaMatch(
  options: ApiMutationOptions<ApiAreaMatchesUuidacceptPatchResponse, string> = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (match) => cacheChanged(queryClient, match),
    onError: (error, uuid) => refetchOnConflict(queryClient, error, uuid),
    ...options,
    async mutationFn(uuid: string) {
      const { data } = await api.apiAreaMatchesUuidacceptPatch({
        path: { uuid },
        throwOnError: true,
      });
      return data;
    },
  });
}
