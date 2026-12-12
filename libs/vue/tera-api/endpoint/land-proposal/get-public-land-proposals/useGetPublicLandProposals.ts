import type { LandProposalCollectionPublicData } from '@lychen/typescript-tera-api-sdk/generated/tera-api';
import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useTeraApi } from '../../../client/useTeraApi';
import { landProposalKeys } from '../queryKeys';
import { mapToModel, type Member } from './mapToModel';

/**
 * The API's own filters of the list. The spec documents the sharing conditions filter as one
 * `sharingConditions` string, but the API (JsonbContainsFilter) reads the list PHP builds from
 * `sharingConditions[]`, which it leaves out: added here.
 */
export type PublicLandProposalFilters = NonNullable<LandProposalCollectionPublicData['query']> & {
  'sharingConditions[]'?: string[];
};

/**
 * A page of the published proposals of the lands the user is not a member of,
 * `GET /api/land_proposals/public`, with the API's own filters. The query fetches again whenever
 * they change.
 */
export function useGetPublicLandProposals(
  filters: MaybeRefOrGetter<PublicLandProposalFilters> = {},
  options: ApiQueryOptions<Collection<Member>> = {},
) {
  const { api } = useTeraApi();

  return useQuery<Collection<Member>, Error, Collection<Member>, QueryKey>({
    queryKey: computed(() => landProposalKeys.public(toValue(filters))),
    ...options,
    async queryFn() {
      const { data } = await api.landProposalCollectionPublic({
        query: toValue(filters),
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });
}
