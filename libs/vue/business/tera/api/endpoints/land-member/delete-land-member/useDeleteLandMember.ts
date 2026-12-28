import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landKeys } from '../../land/queryKeys';
import { landProposalKeys } from '../../land-proposal/queryKeys';
import { landRoleKeys } from '../../land-role/queryKeys';
import { landMemberKeys } from '../queryKeys';

/**
 * Takes a member out of a land, `DELETE /api/land_members/{uuid}`, given its uuid: the user's own
 * membership when they leave it. By default, it then drops it from the cache and refetches the
 * lists, the roles' (which list the members who hold them), the lands' (which count their
 * members, and list the user's own) and the proposals', whose public list leaves out the user's
 * own lands.
 *
 * The user's own membership (`landMemberKeys.mine`) stays cached: its land is not known here, and
 * the land's layout sends back to the dashboard when the land is refused.
 */
export function useDeleteLandMember(options: ApiMutationOptions<void, string> = {}) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, uuid) => {
      // Nothing left to fetch: a refetch would only fail.
      queryClient.removeQueries({ queryKey: landMemberKeys.detail(uuid) });
      return Promise.all([
        queryClient.invalidateQueries({ queryKey: landMemberKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: landRoleKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: landKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: landProposalKeys.lists() }),
      ]);
    },
    ...options,
    async mutationFn(uuid: string) {
      await api.apiLandMembersUuidDelete({ path: { uuid }, throwOnError: true });
    },
  });
}
