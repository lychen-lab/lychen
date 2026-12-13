import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landMemberInvitationKeys } from '../queryKeys';
import { mapToModel, type Model } from './mapToModel';
import { mapToRequest, type UpdateLandMemberInvitationVariables } from './mapToRequest';

/**
 * Changes an invitation to a land (the roles it gives), `PATCH
 * /api/land_member_invitations/{uuid}`, and resolves with it. By default, it then refetches that
 * invitation and the lists.
 */
export function useUpdateLandMemberInvitation(
  options: ApiMutationOptions<Model, UpdateLandMemberInvitationVariables> = {},
) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { id }) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: landMemberInvitationKeys.detail(id) }),
        queryClient.invalidateQueries({ queryKey: landMemberInvitationKeys.lists() }),
      ]),
    ...options,
    async mutationFn(variables: UpdateLandMemberInvitationVariables) {
      const { data } = await api.apiLandMemberInvitationsUuidPatch({
        ...mapToRequest(variables),
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
