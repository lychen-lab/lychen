import { describe, expect, it } from 'vitest';

import { toDate } from './toDate';

describe('toDate', () => {
  it('gives the date of an ISO 8601 date-time', () => {
    expect(toDate('2026-12-24T10:30:00+02:00')).toEqual(new Date(Date.UTC(2026, 11, 24, 8, 30)));
  });

  it.each(['', null, undefined])('gives undefined for %j', (value) => {
    expect(toDate(value)).toBeUndefined();
  });
});
