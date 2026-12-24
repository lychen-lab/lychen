import type { ApiZonesUuidPatchResponse } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useMykoApi } from '../../../client/useMykoApi';
import { zoneKeys } from '../queryKeys';
import { mapToRequest, type UpdateZoneVariables } from './mapToRequest';

/**
 * Changes a zone, `PATCH /api/zones/{uuid}`, and resolves with it. By default, it then
 * refetches that zone and the lists.
 */
export function useUpdateZone(
  options: ApiMutationOptions<ApiZonesUuidPatchResponse, UpdateZoneVariables> = {},
) {
  const { api } = useMykoApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { uuid }) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: zoneKeys.detail(uuid) }),
        queryClient.invalidateQueries({ queryKey: zoneKeys.lists() }),
      ]),
    ...options,
    async mutationFn(variables: UpdateZoneVariables) {
      const { data } = await api.apiZonesUuidPatch({
        ...mapToRequest(variables),
        throwOnError: true,
      });
      return data;
    },
  });
}
