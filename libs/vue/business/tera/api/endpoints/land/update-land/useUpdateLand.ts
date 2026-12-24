import type {
  ApiLandsUuidPatchData,
  ApiLandsUuidPatchResponse,
} from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landMemberInvitationKeys } from '../../land-member-invitation/queryKeys';
import { landProposalKeys } from '../../land-proposal/queryKeys';
import { landKeys } from '../queryKeys';

export interface UpdateLandVariables {
  uuid: string;
  /** The fields to change; those left out are kept. */
  body: ApiLandsUuidPatchData['body'];
}

/**
 * Changes a land, `PATCH /api/lands/{uuid}`, and resolves with it. By default, it then
 * refetches that land and the lists, and the invitations and proposals, which show its name.
 */
export function useUpdateLand(
  options: ApiMutationOptions<ApiLandsUuidPatchResponse, UpdateLandVariables> = {},
) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { uuid }) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: landKeys.detail(uuid) }),
        queryClient.invalidateQueries({ queryKey: landKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: landMemberInvitationKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: landProposalKeys.lists() }),
      ]),
    ...options,
    async mutationFn({ uuid, body }: UpdateLandVariables) {
      const { data } = await api.apiLandsUuidPatch({
        path: { uuid },
        body,
        throwOnError: true,
      });
      return data;
    },
  });
}
