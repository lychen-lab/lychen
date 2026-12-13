import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landMemberInvitationKeys } from '../queryKeys';

/**
 * Withdraws an invitation to a land, `DELETE /api/land_member_invitations/{uuid}`, given its id.
 * By default, it then drops it from the cache and refetches the lists.
 */
export function useDeleteLandMemberInvitation(options: ApiMutationOptions<void, string> = {}) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, id) => {
      // Nothing left to fetch: a refetch would only fail.
      queryClient.removeQueries({ queryKey: landMemberInvitationKeys.detail(id) });
      return queryClient.invalidateQueries({ queryKey: landMemberInvitationKeys.lists() });
    },
    ...options,
    async mutationFn(id: string) {
      await api.apiLandMemberInvitationsUuidDelete({ path: { uuid: id }, throwOnError: true });
    },
  });
}
