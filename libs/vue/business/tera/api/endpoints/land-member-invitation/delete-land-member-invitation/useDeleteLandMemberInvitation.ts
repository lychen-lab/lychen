import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landMemberInvitationKeys } from '../queryKeys';

/**
 * Withdraws an invitation to a land, `DELETE /api/land_member_invitations/{uuid}`, given its uuid.
 * By default, it then drops it from the cache and refetches the lists.
 */
export function useDeleteLandMemberInvitation(options: ApiMutationOptions<void, string> = {}) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, uuid) => {
      // Nothing left to fetch: a refetch would only fail.
      queryClient.removeQueries({ queryKey: landMemberInvitationKeys.detail(uuid) });
      return queryClient.invalidateQueries({ queryKey: landMemberInvitationKeys.lists() });
    },
    ...options,
    async mutationFn(uuid: string) {
      await api.apiLandMemberInvitationsUuidDelete({ path: { uuid }, throwOnError: true });
    },
  });
}
