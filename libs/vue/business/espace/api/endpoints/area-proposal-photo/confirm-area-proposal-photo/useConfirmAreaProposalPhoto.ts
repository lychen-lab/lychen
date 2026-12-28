import type { ApiAreaProposalPhotosUuidconfirmPatchResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { refetchProposal } from '../upkeep';

export interface ConfirmAreaProposalPhotoVariables {
  uuid: string;
  /** Its proposal, which the confirmation makes stale. */
  proposalUuid: string;
}

/**
 * Has the API check the file uploaded for a pending photo and show it,
 * `PATCH /api/area_proposal_photos/{uuid}/confirm`, and resolves with the ready photo. No file yet
 * is a 409; a file other than the one announced is removed, and a 422. By default, it then
 * refetches the proposal and the lists.
 */
export function useConfirmAreaProposalPhoto(
  options: ApiMutationOptions<
    ApiAreaProposalPhotosUuidconfirmPatchResponse,
    ConfirmAreaProposalPhotoVariables
  > = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { proposalUuid }) => refetchProposal(queryClient, proposalUuid),
    ...options,
    async mutationFn({ uuid }: ConfirmAreaProposalPhotoVariables) {
      const { data } = await api.apiAreaProposalPhotosUuidconfirmPatch({
        path: { uuid },
        throwOnError: true,
      });
      return data;
    },
  });
}
