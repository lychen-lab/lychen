import type { ApiAreaProposalsUuidGetResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { isDeletion } from '@lychen/vue-api-query/mercure/useMercure';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import {
  useQueries,
  useQueryClient,
  type QueryKey,
  type UseQueryOptions,
} from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { useEspaceMercure } from '../../../mercure/useEspaceMercure';
import { areaProposalKeys } from '../queryKeys';

export type UseGetEachAreaProposalOptions = Omit<
  ApiQueryOptions<ApiAreaProposalsUuidGetResponse>,
  'queryKey'
> & {
  /** Keeps the proposals in step with the changes anyone makes, pushed over Mercure. */
  live?: boolean;
};

/**
 * Several area proposals, one `GET /api/area_proposals/{uuid}` each, for a list of uuids the
 * collection cannot filter on. One query per uuid, in the order of the uuids, under the key of
 * `useGetAreaProposal`: both share their cache.
 */
export function useGetEachAreaProposal(
  uuids: MaybeRefOrGetter<readonly string[]>,
  options: UseGetEachAreaProposalOptions = {},
) {
  const { api } = useEspaceApi();
  const { live = false, ...queryOptions } = options;

  const queries = useQueries<
    UseQueryOptions<
      ApiAreaProposalsUuidGetResponse,
      Error,
      ApiAreaProposalsUuidGetResponse,
      ApiAreaProposalsUuidGetResponse,
      QueryKey
    >[]
  >({
    queries: computed(() =>
      toValue(uuids).map(
        (
          uuid,
        ): UseQueryOptions<
          ApiAreaProposalsUuidGetResponse,
          Error,
          ApiAreaProposalsUuidGetResponse,
          ApiAreaProposalsUuidGetResponse,
          QueryKey
        > => ({
          ...queryOptions,
          queryKey: areaProposalKeys.detail(uuid),
          async queryFn(): Promise<ApiAreaProposalsUuidGetResponse> {
            const { data } = await api.apiAreaProposalsUuidGet({
              path: { uuid },
              throwOnError: true,
            });
            return data;
          },
        }),
      ),
    ),
  });

  if (live) {
    // One subscription for every proposal, rather than one per uuid.
    const queryClient = useQueryClient();
    useEspaceMercure(
      [{ match: '/api/area_proposals/:uuid', matchType: 'urlpattern' }],
      (update) => {
        const uuid = update['@id'].split('/').pop() ?? '';
        if (!toValue(uuids).includes(uuid)) {
          return;
        }
        if (isDeletion(update)) {
          // Nothing left to show: the refetch tells the query (a 404).
          void queryClient.invalidateQueries({ queryKey: areaProposalKeys.detail(uuid) });
          return;
        }
        // An update carries the proposal exactly as this endpoint returns it: no round trip.
        const proposal = update as ApiAreaProposalsUuidGetResponse;
        queryClient.setQueryData(areaProposalKeys.detail(proposal.uuid), proposal);
      },
    );
  }

  return queries;
}
