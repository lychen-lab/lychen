import type {
  ApiStrainsPostData,
  ApiStrainsPostResponse,
} from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useMykoApi } from '../../../client/useMykoApi';
import { strainKeys } from '../queryKeys';

/**
 * Creates a strain, `POST /api/strains`, and resolves with it. By default, it then refetches the lists.
 */
export function useCreateStrain(
  options: ApiMutationOptions<ApiStrainsPostResponse, ApiStrainsPostData['body']> = {},
) {
  const { api } = useMykoApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: () => queryClient.invalidateQueries({ queryKey: strainKeys.lists() }),
    ...options,
    async mutationFn(body: ApiStrainsPostData['body']) {
      const { data } = await api.apiStrainsPost({ body, throwOnError: true });
      return data;
    },
  });
}
