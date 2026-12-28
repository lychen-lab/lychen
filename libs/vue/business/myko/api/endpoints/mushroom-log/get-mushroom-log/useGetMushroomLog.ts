import type { ApiMushroomLogsUuidGetResponse } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useMykoApi } from '../../../client/useMykoApi';
import { mushroomLogKeys } from '../queryKeys';

/**
 * One mushroom log, `GET /api/mushroom_logs/{uuid}`. The query waits for a uuid, and fetches again
 * whenever it changes.
 */
export function useGetMushroomLog(
  uuid: MaybeRefOrGetter<string | null | undefined>,
  options: ApiQueryOptions<ApiMushroomLogsUuidGetResponse> = {},
) {
  const { api } = useMykoApi();
  const { enabled = true, ...queryOptions } = options;

  return useQuery<ApiMushroomLogsUuidGetResponse, Error, ApiMushroomLogsUuidGetResponse, QueryKey>({
    queryKey: computed(() => mushroomLogKeys.detail(toValue(uuid) ?? '')),
    ...queryOptions,
    enabled: computed(() => Boolean(toValue(uuid)) && toValue(enabled)),
    async queryFn() {
      const current = toValue(uuid);
      if (!current) {
        throw new Error('useGetMushroomLog: there is no uuid to fetch yet.');
      }
      const { data } = await api.apiMushroomLogsUuidGet({
        path: { uuid: current },
        throwOnError: true,
      });
      return data;
    },
  });
}
