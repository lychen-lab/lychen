import type { ApiStrainsUuidPatchResponse } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useMykoApi } from '../../../client/useMykoApi';
import { strainKeys } from '../queryKeys';
import { mapToRequest, type UpdateStrainVariables } from './mapToRequest';

/**
 * Changes a strain, `PATCH /api/strains/{uuid}`, and resolves with it. By default, it then
 * refetches that strain and the lists.
 */
export function useUpdateStrain(
  options: ApiMutationOptions<ApiStrainsUuidPatchResponse, UpdateStrainVariables> = {},
) {
  const { api } = useMykoApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { uuid }) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: strainKeys.detail(uuid) }),
        queryClient.invalidateQueries({ queryKey: strainKeys.lists() }),
      ]),
    ...options,
    async mutationFn(variables: UpdateStrainVariables) {
      const { data } = await api.apiStrainsUuidPatch({
        ...mapToRequest(variables),
        throwOnError: true,
      });
      return data;
    },
  });
}
