import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useMykoApi } from '../../../client/useMykoApi';
import { mushroomLogKeys } from '../queryKeys';
import { mapToModel, type Model } from './mapToModel';
import { mapToRequest, type UpdateMushroomLogVariables } from './mapToRequest';

/**
 * Changes a mushroom log, `PATCH /api/mushroom_logs/{uuid}`, and resolves with it. By default, it
 * then refetches that log and the lists.
 */
export function useUpdateMushroomLog(
  options: ApiMutationOptions<Model, UpdateMushroomLogVariables> = {},
) {
  const { api } = useMykoApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { id }) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: mushroomLogKeys.detail(id) }),
        queryClient.invalidateQueries({ queryKey: mushroomLogKeys.lists() }),
      ]),
    ...options,
    async mutationFn(variables: UpdateMushroomLogVariables) {
      const { data } = await api.apiMushroomLogsUuidPatch({
        ...mapToRequest(variables),
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
