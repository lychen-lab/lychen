import type { LandTaskCreateInput } from '@lychen/typescript-front-model-business/land/LandTask';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landTaskKeys } from '../queryKeys';
import { mapToModel, type Model } from './mapToModel';
import { mapToRequest } from './mapToRequest';

/**
 * Creates a task of a land, `POST /api/land_tasks`, and resolves with it. By default, it then
 * refetches the lists.
 */
export function useCreateLandTask(options: ApiMutationOptions<Model, LandTaskCreateInput> = {}) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: () => queryClient.invalidateQueries({ queryKey: landTaskKeys.lists() }),
    ...options,
    async mutationFn(input: LandTaskCreateInput) {
      const { data } = await api.apiLandTasksPost({ ...mapToRequest(input), throwOnError: true });
      return mapToModel(data);
    },
  });
}
