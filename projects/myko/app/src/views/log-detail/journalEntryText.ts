import { JOURNAL_ENTRY_KIND } from '@lychen/vue-business-myko-core/journal-entry/immutable/journalEntryKind';

/**
 * The text of a journal entry as the timeline shows it. The API writes a change of state as
 * "incubating → fruiting": each state this front knows is translated, any other text stays as it
 * is.
 */
export function journalEntryText(
  { kind, text }: { kind?: string | null; text?: string | null },
  stateLabel: (state: string) => string,
): string | null | undefined {
  if (kind !== JOURNAL_ENTRY_KIND.StateChange || !text) {
    return text;
  }
  return text
    .split(' → ')
    .map((part) => stateLabel(part) || part)
    .join(' → ');
}
