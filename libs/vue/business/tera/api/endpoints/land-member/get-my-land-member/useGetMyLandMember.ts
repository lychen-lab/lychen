import type { LandMemberMeResponse } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useTeraApi } from '../../../client/useTeraApi';
import { landMemberKeys } from '../queryKeys';

/**
 * The current user's own membership of a land, `GET /api/land_members/me?land=`, with every
 * permission it grants: what a screen checks before offering an action. The query waits for the
 * land's uuid, and fetches again whenever it changes.
 */
export function useGetMyLandMember(
  landUuid: MaybeRefOrGetter<string | null | undefined>,
  options: ApiQueryOptions<LandMemberMeResponse> = {},
) {
  const { api } = useTeraApi();
  const { enabled = true, ...queryOptions } = options;

  return useQuery<LandMemberMeResponse, Error, LandMemberMeResponse, QueryKey>({
    queryKey: computed(() => landMemberKeys.mine(toValue(landUuid) ?? '')),
    ...queryOptions,
    enabled: computed(() => Boolean(toValue(landUuid)) && toValue(enabled)),
    async queryFn() {
      const land = toValue(landUuid);
      if (!land) {
        throw new Error('useGetMyLandMember: there is no land to fetch the membership of yet.');
      }
      const { data } = await api.landMemberMe({ query: { land }, throwOnError: true });
      return data;
    },
  });
}
