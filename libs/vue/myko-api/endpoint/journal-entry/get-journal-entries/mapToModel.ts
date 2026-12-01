import type { ApiJournalEntriesGetCollectionResponse } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import type { Collection } from '@lychen/typescript-api-mapping/Collection';
import {
  oneOf,
  optional,
  required,
  toCollection,
  toDate,
} from '@lychen/typescript-api-mapping/mapping';
import {
  JOURNAL_ENTRY_KIND,
  type JournalEntry,
} from '@lychen/typescript-front-model-business/mushroom/JournalEntry';
import type { MushroomLog } from '@lychen/typescript-front-model-business/mushroom/MushroomLog';
import type { WithRequired } from '@lychen/typescript-front-model-business/WithRequired';

/** The fields of each member of the page this endpoint always gives. */
export type Member = WithRequired<JournalEntry, 'id' | 'occurredAt'> & {
  mushroomLog: WithRequired<MushroomLog, 'id'>;
};

/** The page this endpoint returns, as API Platform gives it, its members as the front's model. */
export function mapToModel(data: ApiJournalEntriesGetCollectionResponse): Collection<Member> {
  return toCollection(data, mapToMember);
}

function mapToMember(data: ApiJournalEntriesGetCollectionResponse['member'][number]): Member {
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
