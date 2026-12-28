import type {
  ApiAreaRequestsUuidPatchData,
  ApiAreaRequestsUuidPatchResponse,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaRequestKeys } from '../queryKeys';

export interface UpdateAreaRequestVariables {
  uuid: string;
  /** The fields to change; those left out are kept. */
  body: ApiAreaRequestsUuidPatchData['body'];
}

/**
 * Changes an area request, `PATCH /api/area_requests/{uuid}`, and resolves with it. By default, it then
 * refetches that area request and the lists.
 */
export function useUpdateAreaRequest(
  options: ApiMutationOptions<ApiAreaRequestsUuidPatchResponse, UpdateAreaRequestVariables> = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { uuid }) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: areaRequestKeys.detail(uuid) }),
        queryClient.invalidateQueries({ queryKey: areaRequestKeys.lists() }),
      ]),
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
