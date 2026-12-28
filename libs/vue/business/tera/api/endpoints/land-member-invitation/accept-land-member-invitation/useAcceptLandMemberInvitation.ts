import type { LandMemberInvitationAcceptResponse } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landKeys } from '../../land/queryKeys';
import { landMemberKeys } from '../../land-member/queryKeys';
import { landProposalKeys } from '../../land-proposal/queryKeys';
import { landRoleKeys } from '../../land-role/queryKeys';
import { landMemberInvitationKeys } from '../queryKeys';

/**
 * Accepts an invitation, given its uuid: the `accept` transition of its workflow
 * (`PATCH /api/land_member_invitations/{uuid}/accept`, no body), which makes the invitee a member
 * of the land. It resolves with the invitation, and by default then refetches that invitation and
 * the lists, the land's members and roles (which list the members who hold them), the user's
 * lands, and the proposals, whose public list leaves out the user's own lands.
 */
export function useAcceptLandMemberInvitation(
  options: ApiMutationOptions<LandMemberInvitationAcceptResponse, string> = {},
) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, uuid) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: landMemberInvitationKeys.detail(uuid) }),
        queryClient.invalidateQueries({ queryKey: landMemberInvitationKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: landMemberKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: landRoleKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: landKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: landProposalKeys.lists() }),
      ]),
    ...options,
    async mutationFn(uuid: string) {
      const { data } = await api.landMemberInvitationAccept({
        path: { uuid },
        throwOnError: true,
      });
      return data;
    },
  });
}
