import type {
  ApiFungusSpeciesGetCollectionData,
  ApiFungusSpeciesGetCollectionResponse,
} from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useMykoApi } from '../../../client/useMykoApi';
import { fungusSpeciesKeys } from '../queryKeys';

/**
 * A page of the fungus species, `GET /api/fungus_species`, with the API's own filters. The query
 * fetches again whenever they change. It is common reference data: a selector that needs every one
 * asks for `{ pagination: false }`.
 */
export function useGetFungusSpecies(
  filters: MaybeRefOrGetter<ApiFungusSpeciesGetCollectionData['query']> = {},
  options: ApiQueryOptions<ApiFungusSpeciesGetCollectionResponse> = {},
) {
  const { api } = useMykoApi();

  return useQuery<
    ApiFungusSpeciesGetCollectionResponse,
    Error,
    ApiFungusSpeciesGetCollectionResponse,
    QueryKey
  >({
    queryKey: computed(() => fungusSpeciesKeys.list(toValue(filters))),
    ...options,
    async queryFn() {
      const { data } = await api.apiFungusSpeciesGetCollection({
        query: toValue(filters),
        throwOnError: true,
      });
      return data;
    },
  });
}
