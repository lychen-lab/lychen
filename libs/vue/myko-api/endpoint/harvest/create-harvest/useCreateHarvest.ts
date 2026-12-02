import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useMykoApi } from '../../../client/useMykoApi';
import { journalEntryKeys } from '../../journal-entry/queryKeys';
import { mushroomLogKeys } from '../../mushroom-log/queryKeys';
import { harvestStatKeys } from '../../harvest-stat/queryKeys';
import { harvestKeys } from '../queryKeys';
import { mapToModel, type Model } from './mapToModel';
import { mapToRequest, type CreateHarvestVariables } from './mapToRequest';

/**
 * Weighs a harvest on a mushroom log, `POST /api/harvests`, and resolves with the harvest. The API
 * moves an incubating log to fruiting on its first harvest and records it in its journal: by
 * default, it then refetches the harvests, their statistics, that log (its totals and its state),
 * the lists of logs and the journals.
 */
export function useCreateHarvest(options: ApiMutationOptions<Model, CreateHarvestVariables> = {}) {
  const { api } = useMykoApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: (_, { mushroomLogId }) =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: harvestKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: harvestStatKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: mushroomLogKeys.detail(mushroomLogId) }),
        queryClient.invalidateQueries({ queryKey: mushroomLogKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: journalEntryKeys.lists() }),
      ]),
    ...options,
    async mutationFn(variables: CreateHarvestVariables) {
      const { data } = await api.apiHarvestsPost({
        ...mapToRequest(variables),
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
