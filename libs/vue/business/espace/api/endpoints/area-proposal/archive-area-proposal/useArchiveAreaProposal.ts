import type { ApiAreaProposalsUuidarchivePatchResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { refetchChanged, refetchOnConflict } from '../upkeep';

/**
 * Archives an area proposal waiting for verification or published, `PATCH
 * /api/area_proposals/{uuid}/archive` (owner only), given its uuid, and resolves with it.
 * By default, it then refetches that proposal, the lists and their counts by state. A place that
 * does not allow the transition is a 409 (`readApiStatus`), after which the proposal is refetched.
 */
export function useArchiveAreaProposal(
  options: ApiMutationOptions<ApiAreaProposalsUuidarchivePatchResponse, string> = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, uuid) => refetchChanged(queryClient, uuid),
    onError: (error, uuid) => refetchOnConflict(queryClient, error, uuid),
    ...options,
    async mutationFn(uuid: string) {
      const { data } = await api.apiAreaProposalsUuidarchivePatch({
        path: { uuid },
        throwOnError: true,
      });
      return data;
    },
  });
}
