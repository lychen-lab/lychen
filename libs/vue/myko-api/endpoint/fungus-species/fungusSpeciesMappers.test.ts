import { expect, it } from 'vitest';
import { mapToModel } from './get-fungus-species/mapToModel';

it('maps a page of fungus species, identified by their uuid', () => {
  const page = mapToModel({
    totalItems: 1,
    member: [
      {
        '@id': '/api/fungus_species/0190a1b2-0000-7000-8000-0000000000b2',
        '@type': 'FungusSpecies',
        uuid: '0190a1b2-0000-7000-8000-0000000000b2',
        code: 'shiitake',
        scientificName: 'Lentinula edodes',
      },
    ],
  });

  expect(page.member).toStrictEqual([
    {
      id: '0190a1b2-0000-7000-8000-0000000000b2',
      code: 'shiitake',
      scientificName: 'Lentinula edodes',
    },
  ]);
});
