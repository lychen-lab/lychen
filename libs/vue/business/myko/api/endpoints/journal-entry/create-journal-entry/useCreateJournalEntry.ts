import type { ApiJournalEntriesPostResponse } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { useMykoApi } from '../../../client/useMykoApi';
import { journalEntryKeys } from '../queryKeys';
import { mapToRequest, type CreateJournalEntryVariables } from './mapToRequest';

/**
 * Writes an entry in a mushroom log's journal, `POST /api/journal_entries`, and resolves with the
 * entry. By default, it then refetches the journals, so that the log's timeline shows it.
 */
export function useCreateJournalEntry(
  options: ApiMutationOptions<ApiJournalEntriesPostResponse, CreateJournalEntryVariables> = {},
) {
  const { api } = useMykoApi();
  const queryClient = useQueryClient();

  return useMutation({
    onSuccess: () => queryClient.invalidateQueries({ queryKey: journalEntryKeys.lists() }),
    ...options,
    async mutationFn(variables: CreateJournalEntryVariables) {
      const { data } = await api.apiJournalEntriesPost({
        ...mapToRequest(variables),
        throwOnError: true,
      });
      return data;
    },
  });
}
