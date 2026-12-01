import type { MushroomLogInput } from '@lychen/typescript-front-model-business/mushroom/MushroomLog';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useMykoApi } from '../../../client/useMykoApi';
import { mushroomLogKeys } from '../queryKeys';
import { mapToModel, type Model } from './mapToModel';
import { mapToRequest } from './mapToRequest';

/**
 * Creates a mushroom log, `POST /api/mushroom_logs`, and resolves with it. By default, it then
 * refetches the lists.
 */
export function useCreateMushroomLog(options: ApiMutationOptions<Model, MushroomLogInput> = {}) {
  const { api } = useMykoApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: () => queryClient.invalidateQueries({ queryKey: mushroomLogKeys.lists() }),
    ...options,
    async mutationFn(input: MushroomLogInput) {
      const { data } = await api.apiMushroomLogsPost({
        ...mapToRequest(input),
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
