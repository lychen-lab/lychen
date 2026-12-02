import { describe, expect, it } from 'vitest';

import { formatMonth } from './formatMonth';

describe('formatMonth', () => {
  it('writes the month and its year in the language of the person', () => {
    expect(formatMonth('2026-03', 'fr-FR')).toBe('mars 2026');
    expect(formatMonth('2026-12', 'en-US')).toBe('December 2026');
  });
});
