import type {
  ApiLandRolesUuidPatchData,
  ApiLandRolesUuidPatchResponse,
} from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landMemberKeys } from '../../land-member/queryKeys';
import { landMemberInvitationKeys } from '../../land-member-invitation/queryKeys';
import { landRoleKeys } from '../queryKeys';

export interface UpdateLandRoleVariables {
  uuid: string;
  /** The fields to change; those left out are kept. */
  body: ApiLandRolesUuidPatchData['body'];
}

/**
 * Changes a role of a land, `PATCH /api/land_roles/{uuid}`, and resolves with it. By default, it
 * then refetches that role and the lists, and the members and invitations, which show its name
 * (and the members its permissions).
 */
export function useUpdateLandRole(
  options: ApiMutationOptions<ApiLandRolesUuidPatchResponse, UpdateLandRoleVariables> = {},
) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { uuid }) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: landRoleKeys.detail(uuid) }),
        queryClient.invalidateQueries({ queryKey: landRoleKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: landMemberKeys.all }),
        queryClient.invalidateQueries({ queryKey: landMemberInvitationKeys.lists() }),
      ]),
    ...options,
    async mutationFn({ uuid, body }: UpdateLandRoleVariables) {
      const { data } = await api.apiLandRolesUuidPatch({
        path: { uuid },
        body,
        throwOnError: true,
      });
      return data;
    },
  });
}
