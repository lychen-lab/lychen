import type { ApiLandTasksUuidPatchResponse } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landTaskKeys } from '../queryKeys';
import { mapToRequest, type UpdateLandTaskVariables } from './mapToRequest';

/**
 * Changes a task of a land, `PATCH /api/land_tasks/{uuid}`, and resolves with it. By default, it
 * then refetches that task and the lists.
 */
export function useUpdateLandTask(
  options: ApiMutationOptions<ApiLandTasksUuidPatchResponse, UpdateLandTaskVariables> = {},
) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { uuid }) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: landTaskKeys.detail(uuid) }),
        queryClient.invalidateQueries({ queryKey: landTaskKeys.lists() }),
      ]),
    ...options,
    async mutationFn(variables: UpdateLandTaskVariables) {
      const { data } = await api.apiLandTasksUuidPatch({
        ...mapToRequest(variables),
        throwOnError: true,
      });
      return data;
    },
  });
}
