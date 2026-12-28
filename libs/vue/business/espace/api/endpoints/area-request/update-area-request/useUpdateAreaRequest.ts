import type {
  ApiAreaRequestsUuidPatchData,
  ApiAreaRequestsUuidPatchResponse,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { refetchChanged, refetchOnConflict } from '../upkeep';

export interface UpdateAreaRequestVariables {
  uuid: string;
  /** The fields to change; those left out are kept. */
  body: ApiAreaRequestsUuidPatchData['body'];
}

/**
 * Changes a draft area request, `PATCH /api/area_requests/{uuid}`, and resolves with it. By
 * default, it then refetches that request, the lists and their counts by state. A request that is
 * no longer a draft is a 409 (`readApiStatus`), after which the request is refetched.
 */
export function useUpdateAreaRequest(
  options: ApiMutationOptions<ApiAreaRequestsUuidPatchResponse, UpdateAreaRequestVariables> = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { uuid }) => refetchChanged(queryClient, uuid),
    onError: (error, { uuid }) => refetchOnConflict(queryClient, error, uuid),
    ...options,
    async mutationFn({ uuid, body }: UpdateAreaRequestVariables) {
      const { data } = await api.apiAreaRequestsUuidPatch({
        path: { uuid },
        body,
        throwOnError: true,
      });
      return data;
    },
  });
}
