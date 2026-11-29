import type { ZoneInput } from '@lychen/typescript-front-model-business/mushroom/Zone';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useMykoApi } from '../../../client/useMykoApi';
import { zoneKeys } from '../queryKeys';
import { mapToModel, type Model } from './mapToModel';
import { mapToRequest } from './mapToRequest';

/**
 * Creates a zone, `POST /api/zones`, and resolves with it. By default, it then refetches the lists.
 */
export function useCreateZone(options: ApiMutationOptions<Model, ZoneInput> = {}) {
  const { api } = useMykoApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: () => queryClient.invalidateQueries({ queryKey: zoneKeys.lists() }),
    ...options,
    async mutationFn(input: ZoneInput) {
      const { data } = await api.apiZonesPost({ ...mapToRequest(input), throwOnError: true });
      return mapToModel(data);
    },
  });
}
