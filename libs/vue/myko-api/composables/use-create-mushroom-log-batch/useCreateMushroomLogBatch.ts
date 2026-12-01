import type { MushroomLogBatchInput } from '@lychen/typescript-front-model-business/mushroom/MushroomLogBatchInput';
import {
  runBulk,
  type BulkItemResult,
  type BulkProgress,
} from '@lychen/typescript-myko/bulk/runBulk';
import { mushroomLogBatchLabels } from '@lychen/typescript-myko/labels/mushroomLogBatchLabels';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { shallowRef } from 'vue';
import { useCreateInoculation } from '../../endpoint/inoculation/create-inoculation';
import { journalEntryKeys } from '../../endpoint/journal-entry/queryKeys';
import { useCreateMushroomLog } from '../../endpoint/mushroom-log/create-mushroom-log';
import { mushroomLogKeys } from '../../endpoint/mushroom-log/queryKeys';

/** A log of the batch. */
export interface MushroomLogBatchItem {
  label: string;
  /**
   * Set once the log is created. A failed item that has one is a log that exists but was not
   * inoculated: creating it again would be refused, its label being taken.
   */
  mushroomLogId?: string;
}

/**
 * Creates the logs of a batch (`B-001` to `B-040`), one after the other, each with the batch's
 * inoculation if there is one, before the next log. `mutation` never fails because of a log the API
 * refuses: the others carry on, and it resolves with what happened to each, in the order of the
 * labels. By default, it then refetches the lists of logs and the journal, once for the whole
 * batch. `progress` follows it, undefined until a first batch starts.
 */
export function useCreateMushroomLogBatch(
  options: ApiMutationOptions<BulkItemResult<MushroomLogBatchItem>[], MushroomLogBatchInput> = {},
) {
  const queryClient = useQueryClient();
  // Without their own refetches, which each log would wait for.
  const createMushroomLog = useCreateMushroomLog({ onSuccess: undefined });
  const createInoculation = useCreateInoculation({ onSuccess: undefined });

  const progress = shallowRef<BulkProgress>();

  const mutation = useMutation({
    onSuccess: () =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: mushroomLogKeys.lists() }),
        queryClient.invalidateQueries({ queryKey: journalEntryKeys.lists() }),
      ]),
    ...options,
    mutationFn({ zone, woodSpecies, inoculation, ...numbering }: MushroomLogBatchInput) {
      const items = mushroomLogBatchLabels(numbering).map((label): MushroomLogBatchItem => ({
        label,
      }));

      return runBulk(
        items,
        async (item) => {
          const { id } = await createMushroomLog.mutateAsync({
            zone,
            woodSpecies,
            label: item.label,
          });
          item.mushroomLogId = id;

          if (inoculation) {
            await createInoculation.mutateAsync({ mushroomLogId: id, input: inoculation });
          }
        },
        (current) => {
          progress.value = current;
        },
      );
    },
  });

  return { mutation, progress };
}
