import type {
  ApiLandMemberInvitationsUuidPatchData,
  ApiLandMemberInvitationsUuidPatchResponse,
} from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landMemberInvitationKeys } from '../queryKeys';

export interface UpdateLandMemberInvitationVariables {
  uuid: string;
  /** The fields to change; those left out are kept. */
  body: ApiLandMemberInvitationsUuidPatchData['body'];
}

/**
 * Changes an invitation to a land (the roles it gives), `PATCH
 * /api/land_member_invitations/{uuid}`, and resolves with it. By default, it then refetches that
 * invitation and the lists.
 */
export function useUpdateLandMemberInvitation(
  options: ApiMutationOptions<
    ApiLandMemberInvitationsUuidPatchResponse,
    UpdateLandMemberInvitationVariables
  > = {},
) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { uuid }) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: landMemberInvitationKeys.detail(uuid) }),
        queryClient.invalidateQueries({ queryKey: landMemberInvitationKeys.lists() }),
      ]),
    ...options,
    async mutationFn({ uuid, body }: UpdateLandMemberInvitationVariables) {
      const { data } = await api.apiLandMemberInvitationsUuidPatch({
        path: { uuid },
        body,
        throwOnError: true,
      });
      return data;
    },
  });
}
