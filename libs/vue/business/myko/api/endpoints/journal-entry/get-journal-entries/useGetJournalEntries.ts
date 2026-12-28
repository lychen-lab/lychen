import type {
  ApiJournalEntriesGetCollectionData,
  ApiJournalEntriesGetCollectionResponse,
} from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { ApiQueryOptions } from '@lychen/vue-api-query/options';
import { useQuery, type QueryKey } from '@tanstack/vue-query';
import { computed, toValue, type MaybeRefOrGetter } from 'vue';
import { useMykoApi } from '../../../client/useMykoApi';
import { journalEntryKeys } from '../queryKeys';

/**
 * A page of the journal entries, the most recent first, `GET /api/journal_entries`, with the API's
 * own filters. The query fetches again whenever they change.
 */
export function useGetJournalEntries(
  filters: MaybeRefOrGetter<ApiJournalEntriesGetCollectionData['query']> = {},
  options: ApiQueryOptions<ApiJournalEntriesGetCollectionResponse> = {},
) {
  const { api } = useMykoApi();

  return useQuery<
    ApiJournalEntriesGetCollectionResponse,
    Error,
    ApiJournalEntriesGetCollectionResponse,
    QueryKey
  >({
    queryKey: computed(() => journalEntryKeys.list(toValue(filters))),
    ...options,
    async queryFn() {
      const { data } = await api.apiJournalEntriesGetCollection({
        query: toValue(filters),
        throwOnError: true,
      });
      return data;
    },
  });
}
