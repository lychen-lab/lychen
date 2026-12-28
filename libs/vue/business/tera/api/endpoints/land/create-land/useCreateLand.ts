import type {
  ApiLandsPostData,
  ApiLandsPostResponse,
} from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landKeys } from '../queryKeys';

/** Creates a land, `POST /api/lands`, and resolves with it. By default, it then refetches the lists. */
export function useCreateLand(
  options: ApiMutationOptions<ApiLandsPostResponse, ApiLandsPostData['body']> = {},
) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: () => queryClient.invalidateQueries({ queryKey: landKeys.lists() }),
    ...options,
    async mutationFn(body: ApiLandsPostData['body']) {
      const { data } = await api.apiLandsPost({ body, throwOnError: true });
      return data;
    },
  });
}
