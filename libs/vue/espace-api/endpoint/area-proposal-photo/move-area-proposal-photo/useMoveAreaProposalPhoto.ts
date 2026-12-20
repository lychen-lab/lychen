import type { AreaProposalPhoto } from '@lychen/typescript-front-model-business/area/AreaProposalPhoto';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { refetchProposal } from '../upkeep';
import { mapToModel, type Model } from './mapToModel';

export interface Variables {
  id: string;
  proposalId: string;
  /** From 0, the cover; past the last, it becomes the last. */
  position: NonNullable<AreaProposalPhoto['position']>;
}

/**
 * Moves a ready photo among its proposal's ones, `PATCH /api/area_proposal_photos/{uuid}`, and
 * resolves with it. A pending photo is a 409. By default, it then refetches the proposal, whose
 * other photos moved too, and the lists.
 */
export function useMoveAreaProposalPhoto(options: ApiMutationOptions<Model, Variables> = {}) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { proposalId }) => refetchProposal(queryClient, proposalId),
    ...options,
    async mutationFn({ id, position }: Variables) {
      const { data } = await api.apiAreaProposalPhotosUuidPatch({
        path: { uuid: id },
        body: { position },
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
