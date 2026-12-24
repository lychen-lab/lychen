import type {
  ApiSeedLibrariesPostData,
  ApiSeedLibrariesPostResponse,
} from '@lychen/typescript-flora-api-sdk/generated/flora-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useFloraApi } from '../../../client/useFloraApi';
import { seedLibraryKeys } from '../queryKeys';

/**
 * Creates a seed library, `POST /api/seed_libraries`, and resolves with it. By default, it
 * then refetches the lists.
 */
export function useCreateSeedLibrary(
  options: ApiMutationOptions<ApiSeedLibrariesPostResponse, ApiSeedLibrariesPostData['body']> = {},
) {
  const { api } = useFloraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: () => queryClient.invalidateQueries({ queryKey: seedLibraryKeys.lists() }),
    ...options,
    async mutationFn(body: ApiSeedLibrariesPostData['body']) {
      const { data } = await api.apiSeedLibrariesPost({
        body,
        throwOnError: true,
      });
      return data;
    },
  });
}
