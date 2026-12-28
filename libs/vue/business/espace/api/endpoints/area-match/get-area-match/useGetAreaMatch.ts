import type { ApiAreaMatchesUuidGetResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaMatchKeys } from '../queryKeys';

export type UseGetAreaMatchOptions = ApiQueryOptions<ApiAreaMatchesUuidGetResponse>;

/**
 * One contact of the user's, `GET /api/area_matches/{uuid}`: a 404 for anyone but its two
 * parties. The query waits for a uuid, and fetches again whenever it changes.
 */
export function useGetAreaMatch(
  uuid: MaybeRefOrGetter<string | null | undefined>,
  options: UseGetAreaMatchOptions = {},
) {
  const { api } = useEspaceApi();
  const { enabled = true, ...queryOptions } = options;

  return useQuery<ApiAreaMatchesUuidGetResponse, Error, ApiAreaMatchesUuidGetResponse, QueryKey>({
    queryKey: computed(() => areaMatchKeys.detail(toValue(uuid) ?? '')),
    ...queryOptions,
    enabled: computed(() => Boolean(toValue(uuid)) && toValue(enabled)),
    async queryFn() {
      const current = toValue(uuid);
      if (!current) {
        throw new Error('useGetAreaMatch: there is no uuid to fetch yet.');
      }
      const { data } = await api.apiAreaMatchesUuidGet({
        path: { uuid: current },
        throwOnError: true,
      });
      return data;
    },
  });
}
