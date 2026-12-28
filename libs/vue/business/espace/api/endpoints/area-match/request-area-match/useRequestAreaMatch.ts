import type {
  ApiAreaMatchesPostData,
  ApiAreaMatchesPostResponse,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { cacheChanged } from '../upkeep';

/**
 * Asks a published proposal's owner for a contact, `POST /api/area_matches`, and resolves with
 * it, `requested`. A 422 for a proposal not published or the user's own (`readApiFieldErrors`),
 * a 409 while their contact with it is going on, a 429 past 10 requests a day. By default, it
 * then caches the contact and refetches the lists.
 */
export function useRequestAreaMatch(
  options: ApiMutationOptions<ApiAreaMatchesPostResponse, ApiAreaMatchesPostData['body']> = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (match) => cacheChanged(queryClient, match),
    ...options,
    async mutationFn(body: ApiAreaMatchesPostData['body']) {
      const { data } = await api.apiAreaMatchesPost({ body, throwOnError: true });
      return data;
    },
  });
}
