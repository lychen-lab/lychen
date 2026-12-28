import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landMemberKeys } from '../../land-member/queryKeys';
import { landMemberInvitationKeys } from '../../land-member-invitation/queryKeys';
import { landRoleKeys } from '../queryKeys';

/**
 * Deletes a role of a land, `DELETE /api/land_roles/{uuid}`, given its uuid. By default, it then
 * drops it from the cache and refetches the lists, and the members and invitations that held it.
 */
export function useDeleteLandRole(options: ApiMutationOptions<void, string> = {}) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, uuid) => {
      // Nothing left to fetch: a refetch would only fail.
      queryClient.removeQueries({ queryKey: landRoleKeys.detail(uuid) });
      return Promise.all([
        queryClient.invalidateQueries({ queryKey: landRoleKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: landMemberKeys.all }),
        queryClient.invalidateQueries({ queryKey: landMemberInvitationKeys.lists() }),
      ]);
    },
    ...options,
    async mutationFn(uuid: string) {
      await api.apiLandRolesUuidDelete({ path: { uuid }, throwOnError: true });
    },
  });
}
