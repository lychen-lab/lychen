import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useMykoApi } from '../../../client/useMykoApi';
import { mushroomLogKeys } from '../../mushroom-log/queryKeys';
import { inoculationKeys } from '../queryKeys';
import { mapToModel, type Model } from './mapToModel';
import { mapToRequest, type UpdateInoculationVariables } from './mapToRequest';

/**
 * Changes an inoculation, `PATCH /api/inoculations/{uuid}`, and resolves with it. Its log holds its
 * strain, but its state and its journal stay as they are: by default, it then refetches the
 * inoculation, its log and the lists of logs.
 */
export function useUpdateInoculation(
  options: ApiMutationOptions<Model, UpdateInoculationVariables> = {},
) {
  const { api } = useMykoApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: ({ id, mushroomLog }) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: inoculationKeys.detail(id) }),
        queryClient.invalidateQueries({ queryKey: mushroomLogKeys.detail(mushroomLog.id) }),
        queryClient.invalidateQueries({ queryKey: mushroomLogKeys.lists() }),
      ]),
    ...options,
    async mutationFn(variables: UpdateInoculationVariables) {
      const { data } = await api.apiInoculationsUuidPatch({
        ...mapToRequest(variables),
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
