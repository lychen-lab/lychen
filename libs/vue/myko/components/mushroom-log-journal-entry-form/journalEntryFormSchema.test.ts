import { describe, expect, it } from 'vitest';

import { JOURNAL_ENTRY_KIND } from '@lychen/typescript-front-model-business/mushroom/JournalEntry';

import { journalEntryFormSchema } from './journalEntryFormSchema';

const schema = journalEntryFormSchema((key) => key);

function messages(values: Record<string, unknown>): string[] | undefined {
  return schema.safeParse(values).error?.issues.map((issue) => issue.message);
}

describe('journalEntryFormSchema', () => {
  it('asks for a kind, but never the state change, which only the API writes', () => {
    expect(messages({ text: '' })).toEqual(['kind_required']);
    expect(messages({ kind: JOURNAL_ENTRY_KIND.StateChange })).toEqual(['kind_required']);
  });

  it('gives a soaking without text, and no moment when it is left blank', () => {
    expect(schema.parse({ kind: 'soaking', text: ' ', occurredAt: '' })).toStrictEqual({
      kind: 'soaking',
      text: undefined,
      occurredAt: undefined,
    });
  });

  it('reads the moment in local time', () => {
    expect(schema.parse({ kind: 'watering', occurredAt: '2026-03-12T08:05' }).occurredAt).toEqual(
      new Date(2026, 2, 12, 8, 5),
    );
  });

  it.each(['note', 'observation'])('asks a %s for its text', (kind) => {
    expect(messages({ kind, text: '  ' })).toEqual(['text_required']);
    expect(schema.parse({ kind, text: ' Mycélium blanc ' }).text).toBe('Mycélium blanc');
  });
});
