import type { ApiAreaProposalsUuidGetResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQueries, type QueryKey, type UseQueryOptions } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaProposalKeys } from '../queryKeys';

export type UseGetEachAreaProposalOptions = Omit<
  ApiQueryOptions<ApiAreaProposalsUuidGetResponse>,
  'queryKey'
>;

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

  return useQueries<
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
          ...options,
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
}
