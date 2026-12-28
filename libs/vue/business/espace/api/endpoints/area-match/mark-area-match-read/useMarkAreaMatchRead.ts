import type { ApiAreaMatchesUuidreadPatchResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { cacheChanged } from '../upkeep';

/**
 * Marks the other party's messages of a contact as read by the user, `PATCH
 * /api/area_matches/{uuid}/read`, given its uuid, and resolves with the contact, no message
 * unread. By default, it then caches it and refetches the lists (their counts of unread messages).
 */
export function useMarkAreaMatchRead(
  options: ApiMutationOptions<ApiAreaMatchesUuidreadPatchResponse, string> = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (match) => cacheChanged(queryClient, match),
    ...options,
    async mutationFn(uuid: string) {
      const { data } = await api.apiAreaMatchesUuidreadPatch({
        path: { uuid },
        throwOnError: true,
      });
      return data;
    },
  });
}
