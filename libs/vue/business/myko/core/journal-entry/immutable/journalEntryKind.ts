import type { ObjectValues } from '@lychen/typescript-utils/transformers/ObjectValues';

/** What a journal entry is about. */
export const JOURNAL_ENTRY_KIND = {
  Note: 'note',
  Observation: 'observation',
  Soaking: 'soaking',
  Watering: 'watering',
  Moving: 'moving',
  Treatment: 'treatment',
  Other: 'other',
  /** Written by the API on every change of state of the log, never by a person. */
  StateChange: 'state_change',
} as const;

export type JournalEntryKind = ObjectValues<typeof JOURNAL_ENTRY_KIND>;
