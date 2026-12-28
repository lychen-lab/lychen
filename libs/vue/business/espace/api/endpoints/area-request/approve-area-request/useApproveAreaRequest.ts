import type { ApiAreaRequestsUuidapprovePatchResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaRequestKeys } from '../queryKeys';
import { isAlreadyModerated } from '../../moderation';

/**
 * Approves a submitted area request, `PATCH /api/area_requests/{uuid}/approve`, given its uuid, and
 * resolves with it, now `active`. Moderators only: anyone else gets a 404, and so does a
 * listing they may no longer read; a listing no longer `pending_validation` is a 409. By default,
 * it then caches the answer as the listing and refetches the lists; after a 404 or a 409, it
 * refetches both.
 */
export function useApproveAreaRequest(
  options: ApiMutationOptions<ApiAreaRequestsUuidapprovePatchResponse, string> = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (request) =>
      Promise.all([
        // The answer is the listing as a GET now gives it: no need to ask again (a moderator
        // could not anyway once it is a draft again).
        queryClient.setQueryData(areaRequestKeys.detail(request.uuid), request),
        // It leaves the moderation queue, and joins the public list or its owner's drafts.
        queryClient.invalidateQueries({ queryKey: areaRequestKeys.lists() }),
      ]),
    // Handled in the meantime: what this screen shows of it is stale.
    onError: (error, uuid) =>
      isAlreadyModerated(error)
        ? Promise.all([
            queryClient.invalidateQueries({ queryKey: areaRequestKeys.detail(uuid) }),
            queryClient.invalidateQueries({ queryKey: areaRequestKeys.lists() }),
          ])
        : undefined,
    ...options,
    async mutationFn(uuid: string) {
      const { data } = await api.apiAreaRequestsUuidapprovePatch({
        path: { uuid },
        throwOnError: true,
      });
      return data;
    },
  });
}
