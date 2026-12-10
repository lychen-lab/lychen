import type { ApiMushroomLogsGetCollectionData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useMykoApi } from '../../../client/useMykoApi';
import { mushroomLogKeys } from '../queryKeys';
import { mapToModel, type Member } from './mapToModel';

/** The API's own filters of the list. */
export type MushroomLogFilters = ApiMushroomLogsGetCollectionData['query'];

/**
 * A page of the mushroom logs, `GET /api/mushroom_logs`, with the API's own filters. The query
 * fetches again whenever they change.
 */
export function useGetMushroomLogs(
  filters: MaybeRefOrGetter<MushroomLogFilters> = {},
  options: ApiQueryOptions<Collection<Member>> = {},
) {
  const { api } = useMykoApi();

  return useQuery<Collection<Member>, Error, Collection<Member>, QueryKey>({
    queryKey: computed(() => mushroomLogKeys.list(toValue(filters))),
    ...options,
    async queryFn() {
      const { data } = await api.apiMushroomLogsGetCollection({
        query: toValue(filters),
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
