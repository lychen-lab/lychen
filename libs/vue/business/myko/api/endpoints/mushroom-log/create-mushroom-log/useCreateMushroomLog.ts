import type { ApiMushroomLogsPostResponse } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useMykoApi } from '../../../client/useMykoApi';
import { mushroomLogKeys } from '../queryKeys';
import { mapToRequest, type CreateMushroomLogVariables } from './mapToRequest';

/**
 * Creates a mushroom log, `POST /api/mushroom_logs`, and resolves with it. By default, it then
 * refetches the lists.
 */
export function useCreateMushroomLog(
  options: ApiMutationOptions<ApiMushroomLogsPostResponse, CreateMushroomLogVariables> = {},
) {
  const { api } = useMykoApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: () => queryClient.invalidateQueries({ queryKey: mushroomLogKeys.lists() }),
    ...options,
    async mutationFn(input: CreateMushroomLogVariables) {
      const { data } = await api.apiMushroomLogsPost({
        ...mapToRequest(input),
        throwOnError: true,
      });
      return data;
    },
  });
}
