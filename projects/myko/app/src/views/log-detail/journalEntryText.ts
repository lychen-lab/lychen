import {
  JOURNAL_ENTRY_KIND,
  type JournalEntry,
} from '@lychen/typescript-front-model-business/mushroom/JournalEntry';
import {
  MUSHROOM_LOG_STATE,
  type MushroomLogState,
} from '@lychen/typescript-front-model-business/mushroom/MushroomLog';

/**
 * The text of a journal entry as the timeline shows it. The API writes a change of state as
 * "incubating → fruiting": each state this front knows is translated, any other text stays as it
 * is.
 */
export function journalEntryText(
  { kind, text }: Pick<JournalEntry, 'kind' | 'text'>,
  stateLabel: (state?: MushroomLogState) => string,
): string | undefined {
  if (kind !== JOURNAL_ENTRY_KIND.StateChange || !text) {
    return text;
  }
  return text
    .split(' → ')
    .map((part) => stateLabel(Object.values(MUSHROOM_LOG_STATE).find((s) => s === part)) || part)
    .join(' → ');
}
