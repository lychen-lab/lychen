import type {
  ApiAreaProposalsGetCollectionData,
  ApiAreaProposalsGetCollectionResponse,
} from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { useLiveList } from '@lychen/vue-api-query/mercure/useLiveList';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { useEspaceMercure } from '../../../mercure/useEspaceMercure';
import { areaProposalKeys } from '../queryKeys';
import { LIVE_LIST_MATCHERS, listRules } from './liveList';

export type UseGetAreaProposalsOptions = ApiQueryOptions<ApiAreaProposalsGetCollectionResponse> & {
  /** Keeps the page in step with the changes anyone makes, pushed over Mercure: no refetch. */
  live?: boolean;
};

/**
 * A page of the area proposals the user may see, `GET /api/area_proposals`, with the API's own filters. The
 * query fetches again whenever they change.
 */
export function useGetAreaProposals(
  filters: MaybeRefOrGetter<ApiAreaProposalsGetCollectionData['query']> = {},
  options: UseGetAreaProposalsOptions = {},
) {
  const { api } = useEspaceApi();
  const {
    live = false,
    queryKey = computed(() => areaProposalKeys.list(toValue(filters))),
    ...queryOptions
  } = options;

  const query = useQuery<
    ApiAreaProposalsGetCollectionResponse,
    Error,
    ApiAreaProposalsGetCollectionResponse,
    QueryKey
  >({
    ...queryOptions,
    queryKey,
    async queryFn() {
      const { data } = await api.apiAreaProposalsGetCollection({
        query: toValue(filters),
        throwOnError: true,
      });
      return data;
    },
  });

  if (live) {
    const onUpdate = useLiveList(query, {
      queryKey: () => toValue(queryKey) as QueryKey,
      listsKey: areaProposalKeys.lists(),
      rules: () => listRules(toValue(filters)),
    });
    useEspaceMercure(LIVE_LIST_MATCHERS, onUpdate);
  }

  return query;
}
