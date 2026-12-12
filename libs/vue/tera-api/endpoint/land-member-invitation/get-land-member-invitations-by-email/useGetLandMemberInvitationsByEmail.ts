import type { ApiLandMemberInvitationsbyEmailGetCollectionData } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useTeraApi } from '../../../client/useTeraApi';
import { landMemberInvitationKeys } from '../queryKeys';
import { mapToModel, type Member } from './mapToModel';

/** The API's own filters of the list, the invitee's email among them. */
export type LandMemberInvitationByEmailFilters =
  ApiLandMemberInvitationsbyEmailGetCollectionData['query'];

/**
 * A page of the invitations sent to an email, `GET /api/land_member_invitations/by_email`, with
 * the API's own filters: what the invitee reads. The query waits for them (undefined while the
 * email is not known), and fetches again whenever they change.
 */
export function useGetLandMemberInvitationsByEmail(
  filters: MaybeRefOrGetter<LandMemberInvitationByEmailFilters | undefined>,
  options: ApiQueryOptions<Collection<Member>> = {},
) {
  const { api } = useTeraApi();
  const { enabled = true, ...queryOptions } = options;

  return useQuery<Collection<Member>, Error, Collection<Member>, QueryKey>({
    queryKey: computed(() => landMemberInvitationKeys.byEmail(toValue(filters))),
    ...queryOptions,
    enabled: computed(() => Boolean(toValue(filters)) && toValue(enabled)),
    async queryFn() {
      const query = toValue(filters);
      if (!query) {
        throw new Error('useGetLandMemberInvitationsByEmail: there is no email to fetch yet.');
      }
      const { data } = await api.apiLandMemberInvitationsbyEmailGetCollection({
        query,
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
