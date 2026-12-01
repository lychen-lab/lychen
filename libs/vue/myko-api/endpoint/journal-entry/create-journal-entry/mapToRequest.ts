import type { ApiJournalEntriesPostData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { withoutUndefined } from '@lychen/typescript-api-mapping/mapping';
import type { JournalEntryInput } from '@lychen/typescript-front-model-business/mushroom/JournalEntry';

export interface CreateJournalEntryVariables {
  /** The log the entry is written on: the form only gives the entry. */
  mushroomLogId: string;
  input: JournalEntryInput;
}

/**
 * The request, from the front's input and its log, under the API's names. A moment is sent in UTC
 * (`toISOString()` is right for a moment, not for a day), and left out when blank: the API then
 * uses the current time.
 */
export function mapToRequest({
  mushroomLogId,
  input,
}: CreateJournalEntryVariables): Omit<ApiJournalEntriesPostData, 'url'> {
  return {
    body: withoutUndefined({
      mushroomLog: mushroomLogId,
      kind: input.kind,
      text: input.text,
      occurredAt: input.occurredAt?.toISOString(),
    }),
  };
}
