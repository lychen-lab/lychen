import type { ApiAreaProposalPhotosUuidPatchResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { refetchProposal } from '../upkeep';

export interface MoveAreaProposalPhotoVariables {
  uuid: string;
  proposalUuid: string;
  /** From 0, the cover; past the last, it becomes the last. */
  position: number;
}

/**
 * Moves a ready photo among its proposal's ones, `PATCH /api/area_proposal_photos/{uuid}`, and
 * resolves with it. A pending photo is a 409. By default, it then refetches the proposal, whose
 * other photos moved too, and the lists.
 */
export function useMoveAreaProposalPhoto(
  options: ApiMutationOptions<
    ApiAreaProposalPhotosUuidPatchResponse,
    MoveAreaProposalPhotoVariables
  > = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { proposalUuid }) => refetchProposal(queryClient, proposalUuid),
    ...options,
    async mutationFn({ uuid, position }: MoveAreaProposalPhotoVariables) {
      const { data } = await api.apiAreaProposalPhotosUuidPatch({
        path: { uuid },
        body: { position },
        throwOnError: true,
      });
      return data;
    },
  });
}
