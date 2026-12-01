import { describe, expect, it } from 'vitest';

import type { MushroomLogState } from '@lychen/typescript-front-model-business/mushroom/MushroomLog';

import { journalEntryText } from './journalEntryText';

const labels: Record<string, string> = { prepared: 'Préparée', incubating: 'En incubation' };

function stateLabel(state?: MushroomLogState): string {
  return (state && labels[state]) || '';
}

describe('journalEntryText', () => {
  it('translates the states of a change of state', () => {
    expect(
      journalEntryText({ kind: 'state_change', text: 'prepared → incubating' }, stateLabel),
    ).toBe('Préparée → En incubation');
  });

  it('keeps the text of a change of state it does not know', () => {
    expect(journalEntryText({ kind: 'state_change', text: 'prepared → dried' }, stateLabel)).toBe(
      'Préparée → dried',
    );
  });

  it('leaves the text of any other entry as it is', () => {
    expect(journalEntryText({ kind: 'note', text: 'prepared → incubating' }, stateLabel)).toBe(
      'prepared → incubating',
    );
  });
});
