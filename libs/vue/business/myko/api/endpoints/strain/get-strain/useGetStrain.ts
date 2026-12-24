import type { ApiStrainsUuidGetResponse } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useMykoApi } from '../../../client/useMykoApi';
import { strainKeys } from '../queryKeys';

/**
 * One strain, `GET /api/strains/{uuid}`. The query waits for a uuid, and fetches again whenever it
 * changes.
 */
export function useGetStrain(
  uuid: MaybeRefOrGetter<string | null | undefined>,
  options: ApiQueryOptions<ApiStrainsUuidGetResponse> = {},
) {
  const { api } = useMykoApi();
  const { enabled = true, ...queryOptions } = options;

  return useQuery<ApiStrainsUuidGetResponse, Error, ApiStrainsUuidGetResponse, QueryKey>({
    queryKey: computed(() => strainKeys.detail(toValue(uuid) ?? '')),
    ...queryOptions,
    enabled: computed(() => Boolean(toValue(uuid)) && toValue(enabled)),
    async queryFn() {
      const current = toValue(uuid);
      if (!current) {
        throw new Error('useGetStrain: there is no uuid to fetch yet.');
      }
      const { data } = await api.apiStrainsUuidGet({
        path: { uuid: current },
        throwOnError: true,
      });
      return data;
    },
  });
}
