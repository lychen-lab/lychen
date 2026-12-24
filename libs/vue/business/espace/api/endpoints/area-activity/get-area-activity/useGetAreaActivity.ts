import type { ApiAreaActivitiesUuidGetResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaActivityKeys } from '../queryKeys';

/**
 * One area activity, `GET /api/area_activities/{uuid}`. The query waits for a uuid, and fetches again
 * whenever it changes.
 */
export function useGetAreaActivity(
  uuid: MaybeRefOrGetter<string | null | undefined>,
  options: ApiQueryOptions<ApiAreaActivitiesUuidGetResponse> = {},
) {
  const { api } = useEspaceApi();
  const { enabled = true, ...queryOptions } = options;

  return useQuery<
    ApiAreaActivitiesUuidGetResponse,
    Error,
    ApiAreaActivitiesUuidGetResponse,
    QueryKey
  >({
    queryKey: computed(() => areaActivityKeys.detail(toValue(uuid) ?? '')),
    ...queryOptions,
    enabled: computed(() => Boolean(toValue(uuid)) && toValue(enabled)),
    async queryFn() {
      const current = toValue(uuid);
      if (!current) {
        throw new Error('useGetAreaActivity: there is no uuid to fetch yet.');
      }
      const { data } = await api.apiAreaActivitiesUuidGet({
        path: { uuid: current },
        throwOnError: true,
      });
      return data;
    },
  });
}
