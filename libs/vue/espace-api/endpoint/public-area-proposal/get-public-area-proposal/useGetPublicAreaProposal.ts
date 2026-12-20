import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { usePublicEspaceApi } from '../../../client/useEspaceApi';
import { publicAreaProposalKeys } from '../queryKeys';
import { mapToModel, type Model } from './mapToModel';

/**
 * One published proposal, as anyone reads it without signing in,
 * `GET /api/public/area_proposals/{uuid}`: a 404 for any other. The query waits for an id, and
 * sends no token.
 */
export function useGetPublicAreaProposal(
  id: MaybeRefOrGetter<string | undefined>,
  options: ApiQueryOptions<Model> = {},
) {
  const { api } = usePublicEspaceApi();
  const { enabled = true, ...queryOptions } = options;

  return useQuery<Model, Error, Model, QueryKey>({
    queryKey: computed(() => publicAreaProposalKeys.detail(toValue(id) ?? '')),
    ...queryOptions,
    enabled: computed(() => Boolean(toValue(id)) && toValue(enabled)),
    async queryFn({ signal }) {
      const current = toValue(id);
      if (!current) {
        throw new Error('useGetPublicAreaProposal: there is no id to fetch yet.');
      }
      const { data } = await api.apiPublicareaProposalsUuidGet({
        path: { uuid: current },
        signal,
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
