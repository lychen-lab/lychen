import {
  runBulk,
  type BulkItemResult,
  type BulkProgress,
} from '@lychen/typescript-myko/bulk/runBulk';
import {
  mushroomLogBatchLabels,
  type MushroomLogBatchNumbering,
} from '@lychen/typescript-myko/labels/mushroomLogBatchLabels';
import type { ApiMutationOptions } from '@lychen/vue-api-query/options';
import { useMutation, useQueryClient } from '@tanstack/vue-query';
import { shallowRef } from 'vue';
import {
  useCreateInoculation,
  type CreateInoculationVariables,
} from '../../endpoints/inoculation/create-inoculation';
import { journalEntryKeys } from '../../endpoints/journal-entry/queryKeys';
import { useCreateMushroomLog } from '../../endpoints/mushroom-log/create-mushroom-log';
import { mushroomLogKeys } from '../../endpoints/mushroom-log/queryKeys';

/** The numbering of the labels, and what every log of the batch has. */
export interface CreateMushroomLogBatchVariables extends MushroomLogBatchNumbering {
  /** The uuid of the zone. */
  zone: string;
  /** The uuid of the wood species. */
  woodSpecies?: string;
  inoculation?: CreateInoculationVariables['input'];
}

/** A log of the batch. */
export interface MushroomLogBatchItem {
  label: string;
  /**
   * The log's uuid, set once the log is created. A failed item that has one is a log that exists but was not
   * inoculated: creating it again would be refused, its label being taken.
   */
  mushroomLogUuid?: string;
}

/**
 * Creates the logs of a batch (`B-001` to `B-040`), one after the other, each with the batch's
 * inoculation if there is one, before the next log. `mutation` never fails because of a log the API
 * refuses: the others carry on, and it resolves with what happened to each, in the order of the
 * labels. By default, it then refetches the lists of logs and the journal, once for the whole
 * batch. `progress` follows it, undefined until a first batch starts.
 */
export function useCreateMushroomLogBatch(
  options: ApiMutationOptions<
    BulkItemResult<MushroomLogBatchItem>[],
    CreateMushroomLogBatchVariables
  > = {},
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
    mutationFn({ zone, woodSpecies, inoculation, ...numbering }: CreateMushroomLogBatchVariables) {
      const items = mushroomLogBatchLabels(numbering).map((label): MushroomLogBatchItem => ({
        label,
      }));

      return runBulk(
        items,
        async (item) => {
          const { uuid } = await createMushroomLog.mutateAsync({
            zone,
            woodSpecies,
            label: item.label,
          });
          item.mushroomLogUuid = uuid;

          if (inoculation) {
            await createInoculation.mutateAsync({ mushroomLog: uuid, input: inoculation });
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
