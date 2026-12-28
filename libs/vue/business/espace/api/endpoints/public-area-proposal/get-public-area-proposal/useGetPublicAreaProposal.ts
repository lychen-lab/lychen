import type { ApiPublicareaProposalsUuidGetResponse } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { usePublicEspaceApi } from '../../../client/useEspaceApi';
import { publicAreaProposalKeys } from '../queryKeys';

/**
 * One published proposal, as anyone reads it without signing in,
 * `GET /api/public/area_proposals/{uuid}`: a 404 for any other. The query waits for a uuid, and
 * sends no token.
 */
export function useGetPublicAreaProposal(
  uuid: MaybeRefOrGetter<string | null | undefined>,
  options: ApiQueryOptions<ApiPublicareaProposalsUuidGetResponse> = {},
) {
  const { api } = usePublicEspaceApi();
  const { enabled = true, ...queryOptions } = options;

  return useQuery<
    ApiPublicareaProposalsUuidGetResponse,
    Error,
    ApiPublicareaProposalsUuidGetResponse,
    QueryKey
  >({
    queryKey: computed(() => publicAreaProposalKeys.detail(toValue(uuid) ?? '')),
    ...queryOptions,
    enabled: computed(() => Boolean(toValue(uuid)) && toValue(enabled)),
    async queryFn({ signal }) {
      const current = toValue(uuid);
      if (!current) {
        throw new Error('useGetPublicAreaProposal: there is no uuid to fetch yet.');
      }
      const { data } = await api.apiPublicareaProposalsUuidGet({
        path: { uuid: current },
        signal,
        throwOnError: true,
      });
      return data;
    },
  });
}
