import type {
  ApiZonesPostData,
  ApiZonesPostResponse,
} from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useMykoApi } from '../../../client/useMykoApi';
import { zoneKeys } from '../queryKeys';

/**
 * Creates a zone, `POST /api/zones`, and resolves with it. By default, it then refetches the lists.
 */
export function useCreateZone(
  options: ApiMutationOptions<ApiZonesPostResponse, ApiZonesPostData['body']> = {},
) {
  const { api } = useMykoApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: () => queryClient.invalidateQueries({ queryKey: zoneKeys.lists() }),
    ...options,
    async mutationFn(body: ApiZonesPostData['body']) {
      const { data } = await api.apiZonesPost({ body, throwOnError: true });
      return data;
    },
  });
}
