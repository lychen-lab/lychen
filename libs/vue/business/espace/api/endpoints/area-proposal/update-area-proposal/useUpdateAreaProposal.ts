import type {
  ApiAreaProposalsUuidPatchData,
  ApiAreaProposalsUuidPatchResponse,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { refetchChanged, refetchOnConflict } from '../upkeep';

export interface UpdateAreaProposalVariables {
  uuid: string;
  /** The fields to change; those left out are kept. */
  body: ApiAreaProposalsUuidPatchData['body'];
}

/**
 * Changes an area proposal, `PATCH /api/area_proposals/{uuid}`, and resolves with it. By default, it then
 * refetches that area proposal and the lists. Only a draft can be edited: any other place is a 409
 * (`readApiStatus`), after which the proposal is refetched.
 */
export function useUpdateAreaProposal(
  options: ApiMutationOptions<ApiAreaProposalsUuidPatchResponse, UpdateAreaProposalVariables> = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { uuid }) => refetchChanged(queryClient, uuid),
    onError: (error, { uuid }) => refetchOnConflict(queryClient, error, uuid),
    ...options,
    async mutationFn({ uuid, body }: UpdateAreaProposalVariables) {
      const { data } = await api.apiAreaProposalsUuidPatch({
        path: { uuid },
        body,
        throwOnError: true,
      });
      return data;
    },
  });
}
