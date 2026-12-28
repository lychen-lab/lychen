import type { ApiAreaRequestsUuidsubmitPatchResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { refetchChanged, refetchOnConflict } from '../upkeep';

/**
 * Submits a draft area request to moderation, `PATCH /api/area_requests/{uuid}/submit` (owner
 * only), given its uuid, and resolves with it.
 * By default, it then refetches that request, the lists and their counts by state. A place that
 * does not allow the transition is a 409 (`readApiStatus`), after which the request is refetched.
 */
export function useSubmitAreaRequest(
  options: ApiMutationOptions<ApiAreaRequestsUuidsubmitPatchResponse, string> = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, uuid) => refetchChanged(queryClient, uuid),
    onError: (error, uuid) => refetchOnConflict(queryClient, error, uuid),
    ...options,
    async mutationFn(uuid: string) {
      const { data } = await api.apiAreaRequestsUuidsubmitPatch({
        path: { uuid },
        throwOnError: true,
      });
      return data;
    },
  });
}
