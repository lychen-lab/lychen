import * as z from 'zod';

import {
  JOURNAL_ENTRY_KIND,
  type JournalEntryInput,
} from '@lychen/typescript-front-model-business/mushroom/JournalEntry';

import { optionalMoment, optionalText, type Translate } from '../form-field/fieldSchemas';

/**
 * The kinds a person can write, in the order the chips show them: the routine gestures first, then
 * what is written down. `state_change` is not here: only the API writes it.
 */
export const JOURNAL_ENTRY_FORM_KINDS = [
  JOURNAL_ENTRY_KIND.Soaking,
  JOURNAL_ENTRY_KIND.Watering,
  JOURNAL_ENTRY_KIND.Moving,
  JOURNAL_ENTRY_KIND.Treatment,
  JOURNAL_ENTRY_KIND.Observation,
  JOURNAL_ENTRY_KIND.Note,
  JOURNAL_ENTRY_KIND.Other,
] as const satisfies JournalEntryInput['kind'][];

/** A note and an observation need a text; the other kinds do not. */
export function isJournalEntryTextRequired(kind?: JournalEntryInput['kind']): boolean {
  return kind === JOURNAL_ENTRY_KIND.Note || kind === JOURNAL_ENTRY_KIND.Observation;
}

/**
 * The kind, required, the text (see `isJournalEntryTextRequired`) and the moment, which the API
 * takes as now when it is left blank.
 */
export function journalEntryFormSchema(t: Translate) {
  return z
    .object({
      kind: z.enum(JOURNAL_ENTRY_FORM_KINDS, { error: t('kind_required') }),
      text: optionalText,
      occurredAt: optionalMoment,
    })
    .refine((entry) => entry.text !== undefined || !isJournalEntryTextRequired(entry.kind), {
      message: t('text_required'),
      path: ['text'],
    });
}
