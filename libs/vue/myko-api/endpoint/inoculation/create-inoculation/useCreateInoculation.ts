import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useMykoApi } from '../../../client/useMykoApi';
import { journalEntryKeys } from '../../journal-entry/queryKeys';
import { mushroomLogKeys } from '../../mushroom-log/queryKeys';
import { mapToModel, type Model } from './mapToModel';
import { mapToRequest, type CreateInoculationVariables } from './mapToRequest';

/**
 * Inoculates a prepared mushroom log, `POST /api/inoculations`, and resolves with the inoculation.
 * The API moves the log to incubating and records it in its journal: by default, it then refetches
 * that log, the lists of logs and the journal.
 */
export function useCreateInoculation(
  options: ApiMutationOptions<Model, CreateInoculationVariables> = {},
) {
  const { api } = useMykoApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { mushroomLogId }) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: mushroomLogKeys.detail(mushroomLogId) }),
        queryClient.invalidateQueries({ queryKey: mushroomLogKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: journalEntryKeys.lists() }),
      ]),
    ...options,
    async mutationFn(variables: CreateInoculationVariables) {
      const { data } = await api.apiInoculationsPost({
        ...mapToRequest(variables),
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
