import type { LandMemberInvitationCreateInput } from '@lychen/typescript-front-model-business/land/LandMemberInvitation';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landMemberInvitationKeys } from '../queryKeys';
import { mapToModel, type Model } from './mapToModel';
import { mapToRequest } from './mapToRequest';

/**
 * Invites someone to a land by email, `POST /api/land_member_invitations`, and resolves with the
 * invitation. By default, it then refetches the lists.
 */
export function useCreateLandMemberInvitation(
  options: ApiMutationOptions<Model, LandMemberInvitationCreateInput> = {},
) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: () => queryClient.invalidateQueries({ queryKey: landMemberInvitationKeys.lists() }),
    ...options,
    async mutationFn(input: LandMemberInvitationCreateInput) {
      const { data } = await api.apiLandMemberInvitationsPost({
        ...mapToRequest(input),
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
