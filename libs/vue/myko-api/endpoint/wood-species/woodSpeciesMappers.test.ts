import { expect, it } from 'vitest';
import { mapToModel } from './get-wood-species/mapToModel';

it('maps a page of wood species, identified by their uuid', () => {
  const page = mapToModel({
    totalItems: 1,
    member: [
      {
        '@id': '/api/wood_species/0190a1b2-0000-7000-8000-0000000000c3',
        '@type': 'WoodSpecies',
        uuid: '0190a1b2-0000-7000-8000-0000000000c3',
        code: 'oak',
        scientificName: 'Quercus',
      },
    ],
  });

  expect(page.member).toStrictEqual([
    { id: '0190a1b2-0000-7000-8000-0000000000c3', code: 'oak', scientificName: 'Quercus' },
  ]);
});
