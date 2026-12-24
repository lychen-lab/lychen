import type {
  ApiAreaActivitiesUuidPatchData,
  ApiAreaActivitiesUuidPatchResponse,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaActivityKeys } from '../queryKeys';

export interface UpdateAreaActivityVariables {
  uuid: string;
  /** The fields to change; those left out are kept. */
  body: ApiAreaActivitiesUuidPatchData['body'];
}

/**
 * Changes an area activity, `PATCH /api/area_activities/{uuid}`, and resolves with it. By default, it then
 * refetches that area activity and the lists.
 */
export function useUpdateAreaActivity(
  options: ApiMutationOptions<ApiAreaActivitiesUuidPatchResponse, UpdateAreaActivityVariables> = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { uuid }) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: areaActivityKeys.detail(uuid) }),
        queryClient.invalidateQueries({ queryKey: areaActivityKeys.lists() }),
      ]),
    ...options,
    async mutationFn({ uuid, body }: UpdateAreaActivityVariables) {
      const { data } = await api.apiAreaActivitiesUuidPatch({
        path: { uuid },
        body,
        throwOnError: true,
      });
      return data;
    },
  });
}
