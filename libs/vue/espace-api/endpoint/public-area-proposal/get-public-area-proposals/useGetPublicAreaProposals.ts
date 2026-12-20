import type { ApiPublicareaProposalsGetCollectionData } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { usePublicEspaceApi } from '../../../client/useEspaceApi';
import { publicAreaProposalKeys } from '../queryKeys';
import { mapToModel, type Member } from './mapToModel';

/**
 * A page of the published proposals, as anyone reads them without signing in,
 * `GET /api/public/area_proposals`, with the API's own filters. The query fetches again whenever
 * they change, and sends no token.
 */
export function useGetPublicAreaProposals(
  filters: MaybeRefOrGetter<ApiPublicareaProposalsGetCollectionData['query']> = {},
  options: ApiQueryOptions<Collection<Member>> = {},
) {
  const { api } = usePublicEspaceApi();

  return useQuery<Collection<Member>, Error, Collection<Member>, QueryKey>({
    queryKey: computed(() => publicAreaProposalKeys.list(toValue(filters))),
    ...options,
    async queryFn({ signal }) {
      const { data } = await api.apiPublicareaProposalsGetCollection({
        query: toValue(filters),
        signal,
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
