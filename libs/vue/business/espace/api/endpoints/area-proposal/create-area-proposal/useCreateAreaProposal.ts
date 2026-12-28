import type {
  ApiAreaProposalsPostData,
  ApiAreaProposalsPostResponse,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaProposalKeys } from '../queryKeys';

/**
 * Creates an area proposal, `POST /api/area_proposals`, and resolves with it. By default, it then refetches the
 * lists.
 */
export function useCreateAreaProposal(
  options: ApiMutationOptions<ApiAreaProposalsPostResponse, ApiAreaProposalsPostData['body']> = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: () => queryClient.invalidateQueries({ queryKey: areaProposalKeys.lists() }),
    ...options,
    async mutationFn(body: ApiAreaProposalsPostData['body']) {
      const { data } = await api.apiAreaProposalsPost({
        body,
        throwOnError: true,
      });
      return data;
    },
  });
}
