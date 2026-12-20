import type { AreaMatchCreateInput } from '@lychen/typescript-front-model-business/area/AreaMatch';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { cacheChanged } from '../upkeep';
import { mapToModel, type Model } from './mapToModel';
import { mapToRequest } from './mapToRequest';

/**
 * Asks a published proposal's owner for a contact, `POST /api/area_matches`, and resolves with
 * it, `requested`. A 422 for a proposal not published or the user's own (`readApiFieldErrors`),
 * a 409 while their contact with it is going on, a 429 past 10 requests a day. By default, it
 * then caches the contact and refetches the lists.
 */
export function useRequestAreaMatch(options: ApiMutationOptions<Model, AreaMatchCreateInput> = {}) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (model) => cacheChanged(queryClient, model),
    ...options,
    async mutationFn(input: AreaMatchCreateInput) {
      const { data } = await api.apiAreaMatchesPost({ ...mapToRequest(input), throwOnError: true });
      return mapToModel(data);
    },
  });
}
