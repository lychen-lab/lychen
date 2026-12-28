import type {
  ApiAreaProposalsplaceCountsGetData,
  ApiAreaProposalsplaceCountsGetResponse,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaProposalKeys } from '../queryKeys';

/** The list's filters, but the state: every state is counted. */
export type AreaProposalStateCountsFilters = ApiAreaProposalsplaceCountsGetData['query'];

export type UseGetAreaProposalStateCountsOptions =
  ApiQueryOptions<ApiAreaProposalsplaceCountsGetResponse>;

/**
 * How many of the area proposals the user may see stand in each state, under a list's filters,
 * `GET /api/area_proposals/place_counts`: the counts of the list's tabs. The query fetches again
 * whenever the filters change, and whenever the lists do.
 */
export function useGetAreaProposalStateCounts(
  filters: MaybeRefOrGetter<AreaProposalStateCountsFilters> = {},
  options: UseGetAreaProposalStateCountsOptions = {},
) {
  const { api } = useEspaceApi();

  return useQuery<
    ApiAreaProposalsplaceCountsGetResponse,
    Error,
    ApiAreaProposalsplaceCountsGetResponse,
    QueryKey
  >({
    queryKey: computed(() => areaProposalKeys.stateCounts(toValue(filters))),
    ...options,
    async queryFn() {
      const { data } = await api.apiAreaProposalsplaceCountsGet({
        query: toValue(filters),
        throwOnError: true,
      });
      return data;
    },
  });
}
