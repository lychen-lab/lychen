import type {
  ApiLandRolesPostData,
  ApiLandRolesPostResponse,
} from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landRoleKeys } from '../queryKeys';

/**
 * Creates a role of a land, `POST /api/land_roles`, and resolves with it. By default, it then
 * refetches the lists.
 */
export function useCreateLandRole(
  options: ApiMutationOptions<ApiLandRolesPostResponse, ApiLandRolesPostData['body']> = {},
) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: () => queryClient.invalidateQueries({ queryKey: landRoleKeys.lists() }),
    ...options,
    async mutationFn(body: ApiLandRolesPostData['body']) {
      const { data } = await api.apiLandRolesPost({ body, throwOnError: true });
      return data;
    },
  });
}
