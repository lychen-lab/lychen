import type {
  ApiLandRolesGetCollectionData,
  ApiLandRolesGetCollectionResponse,
} from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useTeraApi } from '../../../client/useTeraApi';
import { landRoleKeys } from '../queryKeys';

/** The API's own filters of the list, the land's uuid among them. */
export type LandRoleFilters = ApiLandRolesGetCollectionData['query'];

/**
 * A page of a land's roles, `GET /api/land_roles?land=`, with the API's own filters. The query
 * waits for them (undefined while the land is not known), and fetches again whenever they change.
 */
export function useGetLandRoles(
  filters: MaybeRefOrGetter<LandRoleFilters | undefined>,
  options: ApiQueryOptions<ApiLandRolesGetCollectionResponse> = {},
) {
  const { api } = useTeraApi();
  const { enabled = true, ...queryOptions } = options;

  return useQuery<
    ApiLandRolesGetCollectionResponse,
    Error,
    ApiLandRolesGetCollectionResponse,
    QueryKey
  >({
    queryKey: computed(() => landRoleKeys.list(toValue(filters))),
    ...queryOptions,
    enabled: computed(() => Boolean(toValue(filters)) && toValue(enabled)),
    async queryFn() {
      const query = toValue(filters);
      if (!query) {
        throw new Error('useGetLandRoles: there is no land to fetch the roles of yet.');
      }
      const { data } = await api.apiLandRolesGetCollection({ query, throwOnError: true });
      return data;
    },
  });
}
