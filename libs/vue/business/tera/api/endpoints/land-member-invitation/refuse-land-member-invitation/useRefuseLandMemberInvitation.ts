import type { LandMemberInvitationRefuseResponse } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landMemberInvitationKeys } from '../queryKeys';

/**
 * Refuses an invitation, given its uuid: the `refuse` transition of its workflow
 * (`PATCH /api/land_member_invitations/{uuid}/refuse`, no body). It resolves with the invitation,
 * and by default then refetches that invitation and the lists: only the invitation changes.
 */
export function useRefuseLandMemberInvitation(
  options: ApiMutationOptions<LandMemberInvitationRefuseResponse, string> = {},
) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, uuid) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: landMemberInvitationKeys.detail(uuid) }),
        queryClient.invalidateQueries({ queryKey: landMemberInvitationKeys.lists() }),
      ]),
    ...options,
    async mutationFn(uuid: string) {
      const { data } = await api.landMemberInvitationRefuse({
        path: { uuid },
        throwOnError: true,
      });
      return data;
    },
  });
}
