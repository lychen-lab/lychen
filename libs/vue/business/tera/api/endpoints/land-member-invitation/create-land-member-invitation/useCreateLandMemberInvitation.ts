import type {
  ApiLandMemberInvitationsPostData,
  ApiLandMemberInvitationsPostResponse,
} from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landMemberInvitationKeys } from '../queryKeys';

/**
 * Invites someone to a land by email, `POST /api/land_member_invitations`, and resolves with the
 * invitation. By default, it then refetches the lists.
 */
export function useCreateLandMemberInvitation(
  options: ApiMutationOptions<
    ApiLandMemberInvitationsPostResponse,
    ApiLandMemberInvitationsPostData['body']
  > = {},
) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: () => queryClient.invalidateQueries({ queryKey: landMemberInvitationKeys.lists() }),
    ...options,
    async mutationFn(body: ApiLandMemberInvitationsPostData['body']) {
      const { data } = await api.apiLandMemberInvitationsPost({
        body,
        throwOnError: true,
      });
      return data;
    },
  });
}
