import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landMemberInvitationKeys } from '../queryKeys';
import { mapToModel, type Model } from './mapToModel';

/**
 * Refuses an invitation, given its id: the `refuse` transition of its workflow
 * (`PATCH /api/land_member_invitations/{uuid}/refuse`, no body). It resolves with the invitation,
 * and by default then refetches that invitation and the lists: only the invitation changes.
 */
export function useRefuseLandMemberInvitation(options: ApiMutationOptions<Model, string> = {}) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, id) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: landMemberInvitationKeys.detail(id) }),
        queryClient.invalidateQueries({ queryKey: landMemberInvitationKeys.lists() }),
      ]),
    ...options,
    async mutationFn(id: string) {
      const { data } = await api.landMemberInvitationRefuse({
        path: { uuid: id },
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
