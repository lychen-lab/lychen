import { describe, expect, it } from 'vitest';
import { mapToModel as mapCreated } from './create-strain/mapToModel';
import { mapToRequest as toCreateRequest } from './create-strain/mapToRequest';
import { mapToModel as mapOne } from './get-strain/mapToModel';
import { mapToModel as mapPage } from './get-strains/mapToModel';
import { mapToModel as mapUpdated } from './update-strain/mapToModel';
import { mapToRequest as toUpdateRequest } from './update-strain/mapToRequest';

const uuid = '0190a1b2-0000-7000-8000-0000000000a1';
const speciesUuid = '0190a1b2-0000-7000-8000-0000000000b2';
const item = {
  '@id': `/api/strains/${uuid}`,
  '@type': 'Strain',
  uuid,
  name: 'M3782',
  supplier: 'Mycelium du Nord',
  notes: null,
  fungusSpecies: speciesUuid,
  createdAt: '2026-03-12T08:30:00+00:00',
  updatedAt: '2026-03-13T09:00:00+00:00',
};
const strain = {
  id: uuid,
  name: 'M3782',
  supplier: 'Mycelium du Nord',
  notes: undefined,
  fungusSpecies: { id: speciesUuid },
  createdAt: new Date('2026-03-12T08:30:00+00:00'),
  updatedAt: new Date('2026-03-13T09:00:00+00:00'),
};
const species = { id: speciesUuid };

describe('strain responses', () => {
  it.each([
    ['read', mapOne],
    ['created', mapCreated],
    ['changed', mapUpdated],
  ])('a %s strain is the front strain, its species given by id', (_, mapToModel) => {
    expect(mapToModel(item)).toStrictEqual(strain);
  });

  it('maps each strain of a page and keeps its total', () => {
    const page = mapPage({ totalItems: 4, member: [item] });

    expect(page.totalItems).toBe(4);
    expect(page.member).toStrictEqual([strain]);
  });

  it('refuses a strain the API gave without its species', () => {
    expect(() => mapOne({ ...item, fungusSpecies: null })).toThrow('fungus species');
  });
});

describe('strain requests', () => {
  it('sends the species by uuid and leaves blank fields out of a creation', () => {
    expect(
      toCreateRequest({ fungusSpecies: species, name: 'M3782', supplier: undefined }),
    ).toStrictEqual({ body: { fungusSpecies: speciesUuid, name: 'M3782' } });
  });

  it('clears the blank fields on an edit', () => {
    expect(
      toUpdateRequest({ id: uuid, input: { fungusSpecies: species, name: 'M3782' } }),
    ).toStrictEqual({
      path: { uuid },
      body: { fungusSpecies: speciesUuid, name: 'M3782', supplier: null, notes: null },
    });
  });
});
