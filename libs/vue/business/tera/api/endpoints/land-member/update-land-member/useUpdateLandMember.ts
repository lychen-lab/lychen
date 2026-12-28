import type {
  ApiLandMembersUuidPatchData,
  ApiLandMembersUuidPatchResponse,
} from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landRoleKeys } from '../../land-role/queryKeys';
import { landMemberKeys } from '../queryKeys';

export interface UpdateLandMemberVariables {
  uuid: string;
  /** The fields to change; those left out are kept. */
  body: ApiLandMembersUuidPatchData['body'];
}

/**
 * Changes a member of a land (their roles), `PATCH /api/land_members/{uuid}`, and resolves with
 * them. By default, it then refetches the members' items, the user's own membership among them
 * (it may be this one), the lists, and the roles' (which list the members who hold them).
 */
export function useUpdateLandMember(
  options: ApiMutationOptions<ApiLandMembersUuidPatchResponse, UpdateLandMemberVariables> = {},
) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: () =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: landMemberKeys.details() }),
        queryClient.invalidateQueries({ queryKey: landMemberKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: landRoleKeys.lists() }),
      ]),
    ...options,
    async mutationFn({ uuid, body }: UpdateLandMemberVariables) {
      const { data } = await api.apiLandMembersUuidPatch({
        path: { uuid },
        body,
        throwOnError: true,
      });
      return data;
    },
  });
}
