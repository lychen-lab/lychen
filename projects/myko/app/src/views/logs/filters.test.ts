import { describe, expect, it } from 'vitest';

import { readLogFilters } from './filters';

describe('readLogFilters', () => {
  it('reads the filters of the list from the query, by the API names', () => {
    expect(
      readLogFilters({
        label: 'B-0',
        zone: 'zone-1',
        state: 'fruiting',
        woodSpecies: 'oak',
        'inoculation.strain.fungusSpecies': 'shiitake',
      }),
    ).toEqual({
      label: 'B-0',
      zone: 'zone-1',
      state: 'fruiting',
      woodSpecies: 'oak',
      'inoculation.strain.fungusSpecies': 'shiitake',
    });
  });

  it('ignores what is not a filter, an empty value and a repeated parameter', () => {
    expect(readLogFilters({ page: '2', label: '', zone: ['a', 'b'], state: null })).toEqual({});
  });
});
