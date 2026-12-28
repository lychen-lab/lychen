import type {
  ApiAreaMatchesUuidmessagesPostData,
  ApiAreaMatchesUuidmessagesPostResponse,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaMatchKeys } from '../queryKeys';
import { refetchOnConflict } from '../upkeep';

export interface SendAreaMatchMessageVariables {
  /** The contact to write in. */
  matchUuid: string;
  body: ApiAreaMatchesUuidmessagesPostData['body'];
}

/**
 * Writes to the other party of a contact, `POST /api/area_matches/{uuid}/messages`, and resolves
 * with the message. Only an accepted (or agreed) contact has a conversation: a 409 otherwise. By
 * default, it then refetches the contact, its conversation and the lists (their preview).
 */
export function useSendAreaMatchMessage(
  options: ApiMutationOptions<
    ApiAreaMatchesUuidmessagesPostResponse,
    SendAreaMatchMessageVariables
  > = {},
) {
  const { api } = useEspaceApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_message, { matchUuid }) =>
      Promise.all([
        // The contact and its conversation, both under its key.
        queryClient.invalidateQueries({ queryKey: areaMatchKeys.detail(matchUuid) }),
        queryClient.invalidateQueries({ queryKey: areaMatchKeys.lists() }),
      ]),
    onError: (error, { matchUuid }) => refetchOnConflict(queryClient, error, matchUuid),
    ...options,
    async mutationFn({ matchUuid, body }: SendAreaMatchMessageVariables) {
      const { data } = await api.apiAreaMatchesUuidmessagesPost({
        path: { uuid: matchUuid },
        body,
        throwOnError: true,
      });
      return data;
    },
  });
}
