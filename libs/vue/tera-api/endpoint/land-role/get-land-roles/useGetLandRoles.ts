import type { ApiLandRolesGetCollectionData } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useTeraApi } from '../../../client/useTeraApi';
import { landRoleKeys } from '../queryKeys';
import { mapToModel, type Member } from './mapToModel';

/** The API's own filters of the list, the land's id among them. */
export type LandRoleFilters = ApiLandRolesGetCollectionData['query'];

/**
 * A page of a land's roles, `GET /api/land_roles?land=`, with the API's own filters. The query
 * waits for them (undefined while the land is not known), and fetches again whenever they change.
 */
export function useGetLandRoles(
  filters: MaybeRefOrGetter<LandRoleFilters | undefined>,
  options: ApiQueryOptions<Collection<Member>> = {},
) {
  const { api } = useTeraApi();
  const { enabled = true, ...queryOptions } = options;

  return useQuery<Collection<Member>, Error, Collection<Member>, QueryKey>({
    queryKey: computed(() => landRoleKeys.list(toValue(filters))),
    ...queryOptions,
    enabled: computed(() => Boolean(toValue(filters)) && toValue(enabled)),
    async queryFn() {
      const query = toValue(filters);
      if (!query) {
        throw new Error('useGetLandRoles: there is no land to fetch the roles of yet.');
      }
      const { data } = await api.apiLandRolesGetCollection({ query, throwOnError: true });
      return mapToModel(data);
    },
  });
}
