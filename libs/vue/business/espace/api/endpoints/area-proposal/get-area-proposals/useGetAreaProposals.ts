import type {
  ApiAreaProposalsGetCollectionData,
  ApiAreaProposalsGetCollectionResponse,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaProposalKeys } from '../queryKeys';

export type UseGetAreaProposalsOptions = ApiQueryOptions<ApiAreaProposalsGetCollectionResponse>;

/**
 * A page of the area proposals the user may see, `GET /api/area_proposals`, with the API's own filters. The
 * query fetches again whenever they change.
 */
export function useGetAreaProposals(
  filters: MaybeRefOrGetter<ApiAreaProposalsGetCollectionData['query']> = {},
  options: UseGetAreaProposalsOptions = {},
) {
  const { api } = useEspaceApi();

  return useQuery<
    ApiAreaProposalsGetCollectionResponse,
    Error,
    ApiAreaProposalsGetCollectionResponse,
    QueryKey
  >({
    queryKey: computed(() => areaProposalKeys.list(toValue(filters))),
    ...options,
    async queryFn() {
      const { data } = await api.apiAreaProposalsGetCollection({
        query: toValue(filters),
        throwOnError: true,
      });
      return data;
    },
  });
}
