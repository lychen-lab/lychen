import type { ApiJournalEntriesPostResponse } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { oneOf, optional, required, toDate } from '@lychen/typescript-api-mapping/mapping';
import {
  JOURNAL_ENTRY_KIND,
  type JournalEntry,
} from '@lychen/typescript-front-model-business/mushroom/JournalEntry';
import type { MushroomLog } from '@lychen/typescript-front-model-business/mushroom/MushroomLog';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of the journal entry this endpoint always gives. */
export type Model = WithRequired<JournalEntry, 'id' | 'occurredAt'> & {
  mushroomLog: WithRequired<MushroomLog, 'id'>;
};

/** The created journal entry as the front's model. */
export function mapToModel(data: ApiJournalEntriesPostResponse): Model {
  return {
    id: required(data.uuid, 'journal entry uuid'),
    // A moment, not a day: the API sends it with its offset.
    occurredAt: required(toDate(data.occurredAt), 'journal entry date'),
    kind: oneOf(JOURNAL_ENTRY_KIND, data.kind),
    text: optional(data.text),
    // The API gives the log by uuid.
    mushroomLog: { id: required(data.mushroomLog, 'journal entry mushroom log') },
    createdAt: toDate(data.createdAt),
  };
}
