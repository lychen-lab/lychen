import type { ApiAreaProposalsUuidGetResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { areaProposalKeys } from '../queryKeys';

export type UseGetAreaProposalOptions = ApiQueryOptions<ApiAreaProposalsUuidGetResponse>;

/**
 * One area proposal, `GET /api/area_proposals/{uuid}`. The query waits for a uuid, and fetches again
 * whenever it changes.
 */
export function useGetAreaProposal(
  uuid: MaybeRefOrGetter<string | null | undefined>,
  options: UseGetAreaProposalOptions = {},
) {
  const { api } = useEspaceApi();
  const { enabled = true, ...queryOptions } = options;

  return useQuery<
    ApiAreaProposalsUuidGetResponse,
    Error,
    ApiAreaProposalsUuidGetResponse,
    QueryKey
  >({
    queryKey: computed(() => areaProposalKeys.detail(toValue(uuid) ?? '')),
    ...queryOptions,
    enabled: computed(() => Boolean(toValue(uuid)) && toValue(enabled)),
    async queryFn() {
      const current = toValue(uuid);
      if (!current) {
        throw new Error('useGetAreaProposal: there is no uuid to fetch yet.');
      }
      const { data } = await api.apiAreaProposalsUuidGet({
        path: { uuid: current },
        throwOnError: true,
      });
      return data;
    },
  });
}
