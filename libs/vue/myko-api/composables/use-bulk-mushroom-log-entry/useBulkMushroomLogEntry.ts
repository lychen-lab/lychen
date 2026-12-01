import type { InoculationInput } from '@lychen/typescript-front-model-business/mushroom/Inoculation';
import type { JournalEntryInput } from '@lychen/typescript-front-model-business/mushroom/JournalEntry';
import { runBulk, type BulkProgress } from '@lychen/typescript-myko/bulk/runBulk';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { shallowRef } from 'vue';
import { useCreateInoculation } from '../../endpoint/inoculation/create-inoculation';
import { useCreateJournalEntry } from '../../endpoint/journal-entry/create-journal-entry';
import { journalEntryKeys } from '../../endpoint/journal-entry/queryKeys';
import { mushroomLogKeys } from '../../endpoint/mushroom-log/queryKeys';

/** A log of a bulk entry: its label is what the recap names it by. */
export interface MushroomLogBulkItem {
  id: string;
  label: string;
}

/**
 * The same entry on many logs: `journalEntry` writes one journal entry on each, `inoculation`
 * inoculates each (the screen only gives it the prepared ones). Each one goes through the logs one
 * after the other, and never fails because of a log the API refuses: the others carry on, and it
 * resolves with what happened to each, in the order of `logs`. By default, it then refetches the
 * lists and details of logs and the journals, once for the whole entry. `progress` follows the
 * entry that runs, undefined until a first one starts.
 */
export function useBulkMushroomLogEntry() {
  const queryClient = useQueryClient();
  // Without their own refetches, which each log would wait for.
  const createJournalEntry = useCreateJournalEntry({ onSuccess: undefined });
  const createInoculation = useCreateInoculation({ onSuccess: undefined });

  const progress = shallowRef<BulkProgress>();

  function bulkMutation<Input>(
    write: (log: MushroomLogBulkItem, input: Input) => Promise<unknown>,
  ) {
    return useMutation({
      mutationFn: ({ logs, input }: { logs: readonly MushroomLogBulkItem[]; input: Input }) =>
        runBulk(
          logs,
          (log) => write(log, input),
          (current) => {
            progress.value = current;
          },
        ),
      onSuccess: () =>
        Promise.all([
          queryClient.invalidateQueries({ queryKey: mushroomLogKeys.lists() }),
          queryClient.invalidateQueries({ queryKey: mushroomLogKeys.details() }),
          queryClient.invalidateQueries({ queryKey: journalEntryKeys.lists() }),
        ]),
    });
  }

  return {
    journalEntry: bulkMutation((log, input: JournalEntryInput) =>
      createJournalEntry.mutateAsync({ mushroomLogId: log.id, input }),
    ),
    inoculation: bulkMutation((log, input: InoculationInput) =>
      createInoculation.mutateAsync({ mushroomLogId: log.id, input }),
    ),
    progress,
  };
}
