import type { LandRoleCreateInput } from '@lychen/typescript-front-model-business/land/LandRole';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landRoleKeys } from '../queryKeys';
import { mapToModel, type Model } from './mapToModel';
import { mapToRequest } from './mapToRequest';

/**
 * Creates a role of a land, `POST /api/land_roles`, and resolves with it. By default, it then
 * refetches the lists.
 */
export function useCreateLandRole(options: ApiMutationOptions<Model, LandRoleCreateInput> = {}) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: () => queryClient.invalidateQueries({ queryKey: landRoleKeys.lists() }),
    ...options,
    async mutationFn(input: LandRoleCreateInput) {
      const { data } = await api.apiLandRolesPost({ ...mapToRequest(input), throwOnError: true });
      return mapToModel(data);
    },
  });
}
