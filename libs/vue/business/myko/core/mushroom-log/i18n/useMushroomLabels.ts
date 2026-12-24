import { INOCULATION_METHOD } from '../../inoculation/immutable/inoculationMethod';
import { JOURNAL_ENTRY_KIND } from '../../journal-entry/immutable/journalEntryKind';
import { MUSHROOM_LOG_STATE } from '../immutable/mushroomLogState';
import { oneOf } from '@lychen/typescript-utils/transformers/oneOf';
import { useI18nExtended } from '@lychen/vue-i18n/composables/useI18nExtended';

import { TRANSLATION_KEY, messages } from '.';

export interface UseMushroomLabels {
  /** "En incubation"… An empty string for a state this front does not know. */
  mushroomLogStateLabel: (state?: string | null) => string;
  /** "Trempage"… An empty string for a kind this front does not know. */
  journalEntryKindLabel: (kind?: string | null) => string;
  /** "Chevilles"… An empty string for a method this front does not know. */
  inoculationMethodLabel: (method?: string | null) => string;
}

/**
 * The names of the model's states, journal kinds and inoculation methods, in the current
 * language. The API may give a value the front does not know yet: a screen then shows nothing
 * rather than a raw key.
 */
export function useMushroomLabels(): UseMushroomLabels {
  const { t } = useI18nExtended({ messages, rootKey: TRANSLATION_KEY, prefixed: true });

  return {
    mushroomLogStateLabel: (state) => (oneOf(MUSHROOM_LOG_STATE, state) ? t(`state.${state}`) : ''),
    journalEntryKindLabel: (kind) =>
      oneOf(JOURNAL_ENTRY_KIND, kind) ? t(`journal_entry_kind.${kind}`) : '',
    inoculationMethodLabel: (method) =>
      oneOf(INOCULATION_METHOD, method) ? t(`inoculation_method.${method}`) : '',
  };
}
