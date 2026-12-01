import { describe, expect, it } from 'vitest';

import { formatRelativeDay } from './relativeDay';

// Months are 0-based in Date: new Date(2026, 4, 20, 0, 5) is 20 May 2026 at 00:05, in local time.
const now = new Date(2026, 4, 20, 0, 5);

describe('formatRelativeDay', () => {
  it.each([
    [new Date(2026, 4, 20, 0, 1), 'aujourd’hui'],
    // Ten minutes earlier, but the day before.
    [new Date(2026, 4, 19, 23, 55), 'hier'],
    [new Date(2026, 4, 17), 'il y a 3 jours'],
    [new Date(2026, 4, 6), 'il y a 2 semaines'],
    [new Date(2026, 1, 19), 'il y a 3 mois'],
    [new Date(2024, 4, 1), 'il y a 2 ans'],
  ])('says how long ago %s was in French', (date, expected) => {
    expect(formatRelativeDay(date, now, 'fr-FR')).toBe(expected);
  });

  it('speaks the language it is given', () => {
    expect(formatRelativeDay(new Date(2026, 4, 19), now, 'en-US')).toBe('yesterday');
    expect(formatRelativeDay(new Date(2026, 4, 17), now, 'en-US')).toBe('3 days ago');
  });
});
