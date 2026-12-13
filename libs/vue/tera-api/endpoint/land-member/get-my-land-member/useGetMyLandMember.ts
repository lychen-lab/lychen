import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useTeraApi } from '../../../client/useTeraApi';
import { landMemberKeys } from '../queryKeys';
import { mapToModel, type Model } from './mapToModel';

/**
 * The current user's own membership of a land, `GET /api/land_members/me?land=`, with every
 * permission it grants: what a screen checks before offering an action. The query waits for the
 * land's id, and fetches again whenever it changes.
 */
export function useGetMyLandMember(
  landId: MaybeRefOrGetter<string | undefined>,
  options: ApiQueryOptions<Model> = {},
) {
  const { api } = useTeraApi();
  const { enabled = true, ...queryOptions } = options;

  return useQuery<Model, Error, Model, QueryKey>({
    queryKey: computed(() => landMemberKeys.mine(toValue(landId) ?? '')),
    ...queryOptions,
    enabled: computed(() => Boolean(toValue(landId)) && toValue(enabled)),
    async queryFn() {
      const land = toValue(landId);
      if (!land) {
        throw new Error('useGetMyLandMember: there is no land to fetch the membership of yet.');
      }
      const { data } = await api.landMemberMe({ query: { land }, throwOnError: true });
      return mapToModel(data);
    },
  });
}
