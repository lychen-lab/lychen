import type {
  ApiAreaProposalsUuidPatchData,
  ApiAreaProposalsUuidPatchResponse,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaProposalKeys } from '../queryKeys';

export interface UpdateAreaProposalVariables {
  uuid: string;
  /** The fields to change; those left out are kept. */
  body: ApiAreaProposalsUuidPatchData['body'];
}

/**
 * Changes an area proposal, `PATCH /api/area_proposals/{uuid}`, and resolves with it. By default, it then
 * refetches that area proposal and the lists.
 */
export function useUpdateAreaProposal(
  options: ApiMutationOptions<ApiAreaProposalsUuidPatchResponse, UpdateAreaProposalVariables> = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { uuid }) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: areaProposalKeys.detail(uuid) }),
        queryClient.invalidateQueries({ queryKey: areaProposalKeys.lists() }),
      ]),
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
