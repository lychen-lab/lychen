import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useMykoApi } from '../../../client/useMykoApi';
import { strainKeys } from '../queryKeys';
import { mapToModel, type Model } from './mapToModel';
import { mapToRequest, type UpdateStrainVariables } from './mapToRequest';

/**
 * Changes a strain, `PATCH /api/strains/{uuid}`, and resolves with it. By default, it then
 * refetches that strain and the lists.
 */
export function useUpdateStrain(options: ApiMutationOptions<Model, UpdateStrainVariables> = {}) {
  const { api } = useMykoApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { id }) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: strainKeys.detail(id) }),
        queryClient.invalidateQueries({ queryKey: strainKeys.lists() }),
      ]),
    ...options,
    async mutationFn(variables: UpdateStrainVariables) {
      const { data } = await api.apiStrainsUuidPatch({
        ...mapToRequest(variables),
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
