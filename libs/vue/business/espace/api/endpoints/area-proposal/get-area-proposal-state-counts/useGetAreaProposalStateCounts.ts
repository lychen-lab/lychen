import type {
  ApiAreaProposalsplaceCountsGetData,
  ApiAreaProposalsplaceCountsGetResponse,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, useQueryClient, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { useEspaceMercure } from '../../../mercure/useEspaceMercure';
import { areaProposalKeys } from '../queryKeys';

/** The list's filters, but the state: every state is counted. */
export type AreaProposalStateCountsFilters = ApiAreaProposalsplaceCountsGetData['query'];

export type UseGetAreaProposalStateCountsOptions =
  ApiQueryOptions<ApiAreaProposalsplaceCountsGetResponse> & {
    /** Refetches the counts whenever anyone creates, changes or deletes a proposal. */
    live?: boolean;
  };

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
  const { live = false, ...queryOptions } = options;

  const query = useQuery<
    ApiAreaProposalsplaceCountsGetResponse,
    Error,
    ApiAreaProposalsplaceCountsGetResponse,
    QueryKey
  >({
    queryKey: computed(() => areaProposalKeys.stateCounts(toValue(filters))),
    ...queryOptions,
    async queryFn() {
      const { data } = await api.apiAreaProposalsplaceCountsGet({
        query: toValue(filters),
        throwOnError: true,
      });
      return data;
    },
  });

  if (live) {
    // A change of one proposal may move it between states: count them all again.
    const queryClient = useQueryClient();
    useEspaceMercure([{ match: '/api/area_proposals/:uuid', matchType: 'urlpattern' }], () =>
      queryClient.invalidateQueries({ queryKey: areaProposalKeys.stateCounts(toValue(filters)) }),
    );
  }

  return query;
}
