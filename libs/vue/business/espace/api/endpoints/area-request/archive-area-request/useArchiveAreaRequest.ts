import type { ApiAreaRequestsUuidarchivePatchResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { refetchChanged, refetchOnConflict } from '../upkeep';

/**
 * Archives an area request waiting for validation or active, `PATCH
 * /api/area_requests/{uuid}/archive` (owner only), given its uuid, and resolves with it.
 * By default, it then refetches that request, the lists and their counts by state. A place that
 * does not allow the transition is a 409 (`readApiStatus`), after which the request is refetched.
 */
export function useArchiveAreaRequest(
  options: ApiMutationOptions<ApiAreaRequestsUuidarchivePatchResponse, string> = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, uuid) => refetchChanged(queryClient, uuid),
    onError: (error, uuid) => refetchOnConflict(queryClient, error, uuid),
    ...options,
    async mutationFn(uuid: string) {
      const { data } = await api.apiAreaRequestsUuidarchivePatch({
        path: { uuid },
        throwOnError: true,
      });
      return data;
    },
  });
}
