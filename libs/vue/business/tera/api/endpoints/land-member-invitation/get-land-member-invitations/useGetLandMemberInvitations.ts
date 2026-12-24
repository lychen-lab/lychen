import type {
  ApiLandMemberInvitationsGetCollectionData,
  ApiLandMemberInvitationsGetCollectionResponse,
} from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useTeraApi } from '../../../client/useTeraApi';
import { landMemberInvitationKeys } from '../queryKeys';

/** The API's own filters of the list, the land's uuid among them. */
export type LandMemberInvitationFilters = ApiLandMemberInvitationsGetCollectionData['query'];

/**
 * A page of the invitations to a land, `GET /api/land_member_invitations?land=`, with the API's
 * own filters. The query waits for them (undefined while the land is not known), and fetches again
 * whenever they change.
 */
export function useGetLandMemberInvitations(
  filters: MaybeRefOrGetter<LandMemberInvitationFilters | undefined>,
  options: ApiQueryOptions<ApiLandMemberInvitationsGetCollectionResponse> = {},
) {
  const { api } = useTeraApi();
  const { enabled = true, ...queryOptions } = options;

  return useQuery<
    ApiLandMemberInvitationsGetCollectionResponse,
    Error,
    ApiLandMemberInvitationsGetCollectionResponse,
    QueryKey
  >({
    queryKey: computed(() => landMemberInvitationKeys.list(toValue(filters))),
    ...queryOptions,
    enabled: computed(() => Boolean(toValue(filters)) && toValue(enabled)),
    async queryFn() {
      const query = toValue(filters);
      if (!query) {
        throw new Error(
          'useGetLandMemberInvitations: there is no land to fetch the invitations to yet.',
        );
      }
      const { data } = await api.apiLandMemberInvitationsGetCollection({
        query,
        throwOnError: true,
      });
      return data;
    },
  });
}
