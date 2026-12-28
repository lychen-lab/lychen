import type { ApiAreaMatchesUuidcancelPatchResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { cacheChanged, refetchOnConflict } from '../upkeep';

/**
 * Withdraws a contact the user asked for, requested or accepted, `PATCH
 * /api/area_matches/{uuid}/cancel`, given its uuid, and resolves with it, now cancelled. The
 * requester only: the owner gets a 404. A contact no longer in a place that allows it is a 409. By
 * default, it then caches the answer and refetches the lists; after a 404 or a 409, it refetches
 * both.
 */
export function useCancelAreaMatch(
  options: ApiMutationOptions<ApiAreaMatchesUuidcancelPatchResponse, string> = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (match) => cacheChanged(queryClient, match),
    onError: (error, uuid) => refetchOnConflict(queryClient, error, uuid),
    ...options,
    async mutationFn(uuid: string) {
      const { data } = await api.apiAreaMatchesUuidcancelPatch({
        path: { uuid },
        throwOnError: true,
      });
      return data;
    },
  });
}
