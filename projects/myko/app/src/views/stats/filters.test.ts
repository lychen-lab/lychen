import { describe, expect, it } from 'vitest';

import { readStatsFilters } from './filters';

describe('readStatsFilters', () => {
  it('reads the grouping and the period from the query', () => {
    expect(
      readStatsFilters({
        groupBy: 'woodSpecies',
        period: 'custom',
        from: '2026-03-12',
        to: '2026-05-01',
      }),
    ).toEqual({ groupBy: 'woodSpecies', period: 'custom', from: '2026-03-12', to: '2026-05-01' });
  });

  it('groups by strain over the current season when the query says nothing', () => {
    expect(readStatsFilters({})).toEqual({ groupBy: 'strain', period: 'season' });
  });

  it('ignores an unknown grouping or period, a repeated parameter and a day that does not exist', () => {
    expect(
      readStatsFilters({
        groupBy: 'colour',
        period: ['year', 'all'],
        from: '2026-02-31',
        to: 'tomorrow',
      }),
    ).toEqual({ groupBy: 'strain', period: 'season' });
  });
});
