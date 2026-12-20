import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { cacheChanged } from '../upkeep';
import { mapToModel, type Model } from './mapToModel';

/**
 * Marks the other party's messages of a contact as read by the user,
 * `PATCH /api/area_matches/{uuid}/read`, given its id, and resolves with the contact, no message
 * unread. By default, it then caches it and refetches the lists (their counts of unread messages).
 */
export function useMarkAreaMatchRead(options: ApiMutationOptions<Model, string> = {}) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (model) => cacheChanged(queryClient, model),
    ...options,
    async mutationFn(id: string) {
      const { data } = await api.apiAreaMatchesUuidreadPatch({
        path: { uuid: id },
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
