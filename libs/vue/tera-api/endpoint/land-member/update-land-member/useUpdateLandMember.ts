import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landRoleKeys } from '../../land-role/queryKeys';
import { landMemberKeys } from '../queryKeys';
import { mapToModel, type Model } from './mapToModel';
import { mapToRequest, type UpdateLandMemberVariables } from './mapToRequest';

/**
 * Changes a member of a land (their roles), `PATCH /api/land_members/{uuid}`, and resolves with
 * them. By default, it then refetches the members' items, the user's own membership among them
 * (it may be this one), the lists, and the roles' (which list the members who hold them).
 */
export function useUpdateLandMember(
  options: ApiMutationOptions<Model, UpdateLandMemberVariables> = {},
) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: () =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: landMemberKeys.details() }),
        queryClient.invalidateQueries({ queryKey: landMemberKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: landRoleKeys.lists() }),
      ]),
    ...options,
    async mutationFn(variables: UpdateLandMemberVariables) {
      const { data } = await api.apiLandMembersUuidPatch({
        ...mapToRequest(variables),
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
