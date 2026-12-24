import type { ApiJournalEntriesGetCollectionData } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { createResourceQueryKeys } from '@lychen/vue-api-query/queryKeys';

export const journalEntryKeys = createResourceQueryKeys<
  ApiJournalEntriesGetCollectionData['query']
>('myko', 'journal-entry');
