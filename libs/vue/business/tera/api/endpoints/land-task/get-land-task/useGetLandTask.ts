import type { ApiLandTasksUuidGetResponse } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useTeraApi } from '../../../client/useTeraApi';
import { landTaskKeys } from '../queryKeys';

/**
 * One task of a land, `GET /api/land_tasks/{uuid}`. The query waits for a uuid, and fetches
 * again whenever it changes.
 */
export function useGetLandTask(
  uuid: MaybeRefOrGetter<string | null | undefined>,
  options: ApiQueryOptions<ApiLandTasksUuidGetResponse> = {},
) {
  const { api } = useTeraApi();
  const { enabled = true, ...queryOptions } = options;

  return useQuery<ApiLandTasksUuidGetResponse, Error, ApiLandTasksUuidGetResponse, QueryKey>({
    queryKey: computed(() => landTaskKeys.detail(toValue(uuid) ?? '')),
    ...queryOptions,
    enabled: computed(() => Boolean(toValue(uuid)) && toValue(enabled)),
    async queryFn() {
      const current = toValue(uuid);
      if (!current) {
        throw new Error('useGetLandTask: there is no uuid to fetch yet.');
      }
      const { data } = await api.apiLandTasksUuidGet({
        path: { uuid: current },
        throwOnError: true,
      });
      return data;
    },
  });
}
