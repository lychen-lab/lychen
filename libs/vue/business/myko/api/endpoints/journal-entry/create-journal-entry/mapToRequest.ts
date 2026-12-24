import type { ApiJournalEntriesPostData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';

export interface CreateJournalEntryVariables {
  /** The uuid of the log the entry is written on: the form only gives the entry. */
  mushroomLog: string;
  input: {
    /** The API uses the current time when left out. */
    occurredAt?: Date;
    kind: ApiJournalEntriesPostData['body']['kind'];
    text?: string;
  };
}

/** The request: the API takes a moment, with its offset. */
export function mapToRequest({
  mushroomLog,
  input,
}: CreateJournalEntryVariables): Omit<ApiJournalEntriesPostData, 'url'> {
  return {
    body: { ...input, mushroomLog, occurredAt: input.occurredAt?.toISOString() },
  };
}
