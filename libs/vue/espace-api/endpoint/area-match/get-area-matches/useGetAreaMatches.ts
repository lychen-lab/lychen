import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import type { ApiAreaMatchesGetCollectionData } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, useQueryClient, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { useEspaceMercure } from '../../../mercure/useEspaceMercure';
import { areaMatchKeys } from '../queryKeys';
import { mapToModel, type Member } from './mapToModel';

export type UseGetAreaMatchesOptions = ApiQueryOptions<Collection<Member>> & {
  /** Refetches the list whenever one of the user's contacts changes or gets a message. */
  live?: boolean;
};

/**
 * A page of the user's contacts, `GET /api/area_matches`, the latest first: those on their
 * proposals (`role: 'owner'`), those they asked for (`role: 'requester'`), or both.
 */
export function useGetAreaMatches(
  filters: MaybeRefOrGetter<ApiAreaMatchesGetCollectionData['query']> = {},
  options: UseGetAreaMatchesOptions = {},
) {
  const { api } = useEspaceApi();
  const { live = false, ...queryOptions } = options;

  const query = useQuery<Collection<Member>, Error, Collection<Member>, QueryKey>({
    queryKey: computed(() => areaMatchKeys.list(toValue(filters))),
    ...queryOptions,
    async queryFn({ signal }) {
      const { data } = await api.apiAreaMatchesGetCollection({
        query: toValue(filters),
        signal,
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });

  if (live) {
    const queryClient = useQueryClient();
    useEspaceMercure(
      [
        // The hub sends the user their own contacts only: its token grants them their topic,
        // which every update of theirs carries next to the contact's.
        { match: '/api/area_matches/:uuid', matchType: 'urlpattern' },
        { match: '/api/area_matches/:uuid/messages', matchType: 'urlpattern' },
      ],
      () => queryClient.invalidateQueries({ queryKey: areaMatchKeys.lists() }),
    );
  }

  return query;
}
