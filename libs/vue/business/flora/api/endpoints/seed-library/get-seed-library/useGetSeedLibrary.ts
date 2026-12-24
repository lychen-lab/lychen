import type { ApiSeedLibrariesUuidGetResponse } from '@lychen/typescript-flora-api-sdk/generated/flora-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useFloraApi } from '../../../client/useFloraApi';
import { seedLibraryKeys } from '../queryKeys';

/**
 * One seed library, `GET /api/seed_libraries/{uuid}`. The query waits for a uuid, and
 * fetches again whenever it changes.
 */
export function useGetSeedLibrary(
  uuid: MaybeRefOrGetter<string | null | undefined>,
  options: ApiQueryOptions<ApiSeedLibrariesUuidGetResponse> = {},
) {
  const { api } = useFloraApi();
  const { enabled = true, ...queryOptions } = options;

  return useQuery<
    ApiSeedLibrariesUuidGetResponse,
    Error,
    ApiSeedLibrariesUuidGetResponse,
    QueryKey
  >({
    queryKey: computed(() => seedLibraryKeys.detail(toValue(uuid) ?? '')),
    ...queryOptions,
    enabled: computed(() => Boolean(toValue(uuid)) && toValue(enabled)),
    async queryFn() {
      const current = toValue(uuid);
      if (!current) {
        throw new Error('useGetSeedLibrary: there is no uuid to fetch yet.');
      }
      const { data } = await api.apiSeedLibrariesUuidGet({
        path: { uuid: current },
        throwOnError: true,
      });
      return data;
    },
  });
}
