import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landMemberKeys } from '../../land-member/queryKeys';
import { landMemberInvitationKeys } from '../../land-member-invitation/queryKeys';
import { landRoleKeys } from '../queryKeys';
import { mapToModel, type Model } from './mapToModel';
import { mapToRequest, type UpdateLandRoleVariables } from './mapToRequest';

/**
 * Changes a role of a land, `PATCH /api/land_roles/{uuid}`, and resolves with it. By default, it
 * then refetches that role and the lists, and the members and invitations, which show its name
 * (and the members its permissions).
 */
export function useUpdateLandRole(
  options: ApiMutationOptions<Model, UpdateLandRoleVariables> = {},
) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { id }) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: landRoleKeys.detail(id) }),
        queryClient.invalidateQueries({ queryKey: landRoleKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: landMemberKeys.all }),
        queryClient.invalidateQueries({ queryKey: landMemberInvitationKeys.lists() }),
      ]),
    ...options,
    async mutationFn(variables: UpdateLandRoleVariables) {
      const { data } = await api.apiLandRolesUuidPatch({
        ...mapToRequest(variables),
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
