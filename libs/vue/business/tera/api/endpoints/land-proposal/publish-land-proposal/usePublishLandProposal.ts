import type { ApiLandProposalsUuidpublishPatchResponse } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useTeraApi } from '../../../client/useTeraApi';
import { landProposalKeys } from '../queryKeys';

/**
 * Publishes a land proposal, given its uuid: the `publish` transition of its workflow
 * (`PATCH /api/land_proposals/{uuid}/publish`, no body). It resolves with where the proposal
 * stands, and by default then refetches that proposal and the lists.
 */
export function usePublishLandProposal(
  options: ApiMutationOptions<ApiLandProposalsUuidpublishPatchResponse, string> = {},
) {
  const { api } = useTeraApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, uuid) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: landProposalKeys.detail(uuid) }),
        queryClient.invalidateQueries({ queryKey: landProposalKeys.lists() }),
      ]),
    ...options,
    async mutationFn(uuid: string) {
      const { data } = await api.apiLandProposalsUuidpublishPatch({
        path: { uuid },
        throwOnError: true,
      });
      return data;
    },
  });
}
