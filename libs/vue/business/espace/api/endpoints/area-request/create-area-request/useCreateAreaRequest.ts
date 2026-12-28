import type {
  ApiAreaRequestsPostData,
  ApiAreaRequestsPostResponse,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaRequestKeys } from '../queryKeys';

/**
 * Creates an area request, `POST /api/area_requests`, and resolves with it. By default, it then refetches the
 * lists.
 */
export function useCreateAreaRequest(
  options: ApiMutationOptions<ApiAreaRequestsPostResponse, ApiAreaRequestsPostData['body']> = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: () => queryClient.invalidateQueries({ queryKey: areaRequestKeys.lists() }),
    ...options,
    async mutationFn(body: ApiAreaRequestsPostData['body']) {
      const { data } = await api.apiAreaRequestsPost({
        body,
        throwOnError: true,
      });
      return data;
    },
  });
}
