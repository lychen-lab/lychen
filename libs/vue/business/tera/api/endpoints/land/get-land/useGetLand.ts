import type { ApiLandsUuidGetResponse } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useTeraApi } from '../../../client/useTeraApi';
import { landKeys } from '../queryKeys';

/**
 * One land, `GET /api/lands/{uuid}`. The query waits for a uuid, and fetches again
 * whenever it changes.
 */
export function useGetLand(
  uuid: MaybeRefOrGetter<string | null | undefined>,
  options: ApiQueryOptions<ApiLandsUuidGetResponse> = {},
) {
  const { api } = useTeraApi();
  const { enabled = true, ...queryOptions } = options;

  return useQuery<ApiLandsUuidGetResponse, Error, ApiLandsUuidGetResponse, QueryKey>({
    queryKey: computed(() => landKeys.detail(toValue(uuid) ?? '')),
    ...queryOptions,
    enabled: computed(() => Boolean(toValue(uuid)) && toValue(enabled)),
    async queryFn() {
      const current = toValue(uuid);
      if (!current) {
        throw new Error('useGetLand: there is no uuid to fetch yet.');
      }
      const { data } = await api.apiLandsUuidGet({ path: { uuid: current }, throwOnError: true });
      return data;
    },
  });
}
