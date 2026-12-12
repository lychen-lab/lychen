import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landMemberInvitationKeys } from '../../land-member-invitation/queryKeys';
import { landProposalKeys } from '../../land-proposal/queryKeys';
import { landKeys } from '../queryKeys';
import { mapToModel, type Model } from './mapToModel';
import { mapToRequest, type UpdateLandVariables } from './mapToRequest';

/**
 * Changes a land, `PATCH /api/lands/{uuid}`, and resolves with it. By default, it then
 * refetches that land and the lists, and the invitations and proposals, which show its name.
 */
export function useUpdateLand(options: ApiMutationOptions<Model, UpdateLandVariables> = {}) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { id }) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: landKeys.detail(id) }),
        queryClient.invalidateQueries({ queryKey: landKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: landMemberInvitationKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: landProposalKeys.lists() }),
      ]),
    ...options,
    async mutationFn(variables: UpdateLandVariables) {
      const { data } = await api.apiLandsUuidPatch({
        ...mapToRequest(variables),
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
