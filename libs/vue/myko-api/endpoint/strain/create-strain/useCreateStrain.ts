import type { StrainInput } from '@lychen/typescript-front-model-business/mushroom/Strain';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useMykoApi } from '../../../client/useMykoApi';
import { strainKeys } from '../queryKeys';
import { mapToModel, type Model } from './mapToModel';
import { mapToRequest } from './mapToRequest';

/**
 * Creates a strain, `POST /api/strains`, and resolves with it. By default, it then refetches the lists.
 */
export function useCreateStrain(options: ApiMutationOptions<Model, StrainInput> = {}) {
  const { api } = useMykoApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: () => queryClient.invalidateQueries({ queryKey: strainKeys.lists() }),
    ...options,
    async mutationFn(input: StrainInput) {
      const { data } = await api.apiStrainsPost({ ...mapToRequest(input), throwOnError: true });
      return mapToModel(data);
    },
  });
}
