import type {
  ApiAreaActivitiesPostData,
  ApiAreaActivitiesPostResponse,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaActivityKeys } from '../queryKeys';

/**
 * Creates an area activity, `POST /api/area_activities`, and resolves with it. By default, it then refetches the
 * lists.
 */
export function useCreateAreaActivity(
  options: ApiMutationOptions<
    ApiAreaActivitiesPostResponse,
    ApiAreaActivitiesPostData['body']
  > = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: () => queryClient.invalidateQueries({ queryKey: areaActivityKeys.lists() }),
    ...options,
    async mutationFn(body: ApiAreaActivitiesPostData['body']) {
      const { data } = await api.apiAreaActivitiesPost({
        body,
        throwOnError: true,
      });
      return data;
    },
  });
}
