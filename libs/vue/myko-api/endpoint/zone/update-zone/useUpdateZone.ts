import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useMykoApi } from '../../../client/useMykoApi';
import { zoneKeys } from '../queryKeys';
import { mapToModel, type Model } from './mapToModel';
import { mapToRequest, type UpdateZoneVariables } from './mapToRequest';

/**
 * Changes a zone, `PATCH /api/zones/{uuid}`, and resolves with it. By default, it then
 * refetches that zone and the lists.
 */
export function useUpdateZone(options: ApiMutationOptions<Model, UpdateZoneVariables> = {}) {
  const { api } = useMykoApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { id }) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: zoneKeys.detail(id) }),
        queryClient.invalidateQueries({ queryKey: zoneKeys.lists() }),
      ]),
    ...options,
    async mutationFn(variables: UpdateZoneVariables) {
      const { data } = await api.apiZonesUuidPatch({
        ...mapToRequest(variables),
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
