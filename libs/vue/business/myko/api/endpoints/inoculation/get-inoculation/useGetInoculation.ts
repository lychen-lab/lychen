import type { ApiInoculationsUuidGetResponse } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useMykoApi } from '../../../client/useMykoApi';
import { inoculationKeys } from '../queryKeys';

/**
 * One inoculation, `GET /api/inoculations/{uuid}`. The query waits for a uuid, and fetches again
 * whenever it changes.
 */
export function useGetInoculation(
  uuid: MaybeRefOrGetter<string | null | undefined>,
  options: ApiQueryOptions<ApiInoculationsUuidGetResponse> = {},
) {
  const { api } = useMykoApi();
  const { enabled = true, ...queryOptions } = options;

  return useQuery<ApiInoculationsUuidGetResponse, Error, ApiInoculationsUuidGetResponse, QueryKey>({
    queryKey: computed(() => inoculationKeys.detail(toValue(uuid) ?? '')),
    ...queryOptions,
    enabled: computed(() => Boolean(toValue(uuid)) && toValue(enabled)),
    async queryFn() {
      const current = toValue(uuid);
      if (!current) {
        throw new Error('useGetInoculation: there is no uuid to fetch yet.');
      }
      const { data } = await api.apiInoculationsUuidGet({
        path: { uuid: current },
        throwOnError: true,
      });
      return data;
    },
  });
}
