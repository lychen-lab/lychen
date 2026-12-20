import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaMatchKeys } from '../queryKeys';
import { refetchOnConflict } from '../upkeep';
import { mapToModel, type Model } from './mapToModel';
import { mapToRequest, type SendAreaMatchMessageVariables } from './mapToRequest';

/**
 * Writes to the other party of a contact, `POST /api/area_matches/{uuid}/messages`, and resolves
 * with the message. Only an accepted (or agreed) contact has a conversation: a 409 otherwise. By
 * default, it then refetches the contact, its conversation and the lists (their preview).
 */
export function useSendAreaMatchMessage(
  options: ApiMutationOptions<Model, SendAreaMatchMessageVariables> = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_message, { matchId }) =>
      Promise.all([
        // The contact and its conversation, both under its key.
        queryClient.invalidateQueries({ queryKey: areaMatchKeys.detail(matchId) }),
        queryClient.invalidateQueries({ queryKey: areaMatchKeys.lists() }),
      ]),
    onError: (error, { matchId }) => refetchOnConflict(queryClient, error, matchId),
    ...options,
    async mutationFn(variables: SendAreaMatchMessageVariables) {
      const { data } = await api.apiAreaMatchesUuidmessagesPost({
        ...mapToRequest(variables),
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
