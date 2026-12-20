import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, useQueryClient, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useEspaceApi } from '../../../client/useEspaceApi';
import { useEspaceMercure } from '../../../mercure/useEspaceMercure';
import { areaMatchKeys } from '../queryKeys';
import { mapToModel, type Model } from './mapToModel';

export type UseGetAreaMatchOptions = ApiQueryOptions<Model> & {
  /** Refetches the contact whenever either party changes it, pushed over Mercure. */
  live?: boolean;
};

/**
 * One contact of the user's, `GET /api/area_matches/{uuid}`: a 404 for anyone but its two
 * parties. The query waits for an id, and fetches again whenever it changes.
 */
export function useGetAreaMatch(
  id: MaybeRefOrGetter<string | undefined>,
  options: UseGetAreaMatchOptions = {},
) {
  const { api } = useEspaceApi();
  const { enabled = true, live = false, ...queryOptions } = options;

  const query = useQuery<Model, Error, Model, QueryKey>({
    queryKey: computed(() => areaMatchKeys.detail(toValue(id) ?? '')),
    ...queryOptions,
    enabled: computed(() => Boolean(toValue(id)) && toValue(enabled)),
    async queryFn() {
      const current = toValue(id);
      if (!current) {
        throw new Error('useGetAreaMatch: there is no id to fetch yet.');
      }
      const { data } = await api.apiAreaMatchesUuidGet({
        path: { uuid: current },
        throwOnError: true,
      });
      return mapToModel(data);
    },
  });

  if (live) {
    const queryClient = useQueryClient();
    useEspaceMercure(
      () => {
        const current = toValue(id);
        return current ? [{ match: `/api/area_matches/${current}` }] : [];
      },
      // An update leaves out what depends on who reads it (the user's side, their unread
      // messages): read the contact again rather than apply it. Its conversation has its own.
      () =>
        queryClient.invalidateQueries({
          queryKey: areaMatchKeys.detail(toValue(id) ?? ''),
          exact: true,
        }),
    );
  }

  return query;
}
