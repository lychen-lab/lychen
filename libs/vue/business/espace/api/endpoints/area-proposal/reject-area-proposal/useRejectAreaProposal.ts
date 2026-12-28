import type {
  ApiAreaProposalsUuidrejectPatchData,
  ApiAreaProposalsUuidrejectPatchResponse,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaProposalKeys } from '../queryKeys';
import { isAlreadyModerated } from '../../moderation';

export interface RejectAreaProposalVariables {
  uuid: string;
  /** The reason, which the API requires and the owner reads on their draft. */
  body: ApiAreaProposalsUuidrejectPatchData['body'];
}

/**
 * Sends a submitted area proposal back to its owner as a draft, with the reason,
 * `PATCH /api/area_proposals/{uuid}/reject`, and resolves with it. Moderators only: anyone else
 * gets a 404, and so does a listing they may no longer read; a listing no longer
 * `verification` is a 409, a missing reason a 422. By default, it then caches the answer as
 * the listing and refetches the lists; after a 404 or a 409, it refetches both.
 */
export function useRejectAreaProposal(
  options: ApiMutationOptions<
    ApiAreaProposalsUuidrejectPatchResponse,
    RejectAreaProposalVariables
  > = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (proposal) =>
      Promise.all([
        // The answer is the listing as a GET now gives it: no need to ask again (a moderator
        // could not anyway once it is a draft again).
        queryClient.setQueryData(areaProposalKeys.detail(proposal.uuid), proposal),
        // It leaves the moderation queue, and joins the public list or its owner's drafts.
        queryClient.invalidateQueries({ queryKey: areaProposalKeys.lists() }),
      ]),
    // Handled in the meantime: what this screen shows of it is stale.
    onError: (error, { uuid }) =>
      isAlreadyModerated(error)
        ? Promise.all([
            queryClient.invalidateQueries({ queryKey: areaProposalKeys.detail(uuid) }),
            queryClient.invalidateQueries({ queryKey: areaProposalKeys.lists() }),
          ])
        : undefined,
    ...options,
    async mutationFn({ uuid, body }: RejectAreaProposalVariables) {
      const { data } = await api.apiAreaProposalsUuidrejectPatch({
        path: { uuid },
        body,
        throwOnError: true,
      });
      return data;
    },
  });
}
