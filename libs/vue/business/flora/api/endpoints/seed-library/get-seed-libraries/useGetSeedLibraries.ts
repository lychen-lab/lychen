import type {
  ApiSeedLibrariesGetCollectionData,
  ApiSeedLibrariesGetCollectionResponse,
} from '@lychen/typescript-flora-api-sdk/generated/flora-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useFloraApi } from '../../../client/useFloraApi';
import { seedLibraryKeys } from '../queryKeys';

/**
 * A page of the seed libraries, `GET /api/seed_libraries`, with the API's own filters. The
 * query fetches again whenever they change.
 */
export function useGetSeedLibraries(
  filters: MaybeRefOrGetter<ApiSeedLibrariesGetCollectionData['query']> = {},
  options: ApiQueryOptions<ApiSeedLibrariesGetCollectionResponse> = {},
) {
  const { api } = useFloraApi();

  return useQuery<
    ApiSeedLibrariesGetCollectionResponse,
    Error,
    ApiSeedLibrariesGetCollectionResponse,
    QueryKey
  >({
    queryKey: computed(() => seedLibraryKeys.list(toValue(filters))),
    ...options,
    async queryFn() {
      const { data } = await api.apiSeedLibrariesGetCollection({
        query: toValue(filters),
        throwOnError: true,
      });
      return data;
    },
  });
}
