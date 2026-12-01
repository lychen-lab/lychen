import { describe, expect, it } from 'vitest';
import { mapToModel as mapCreated } from './create-mushroom-log/mapToModel';
import { mapToRequest as toCreateRequest } from './create-mushroom-log/mapToRequest';
import { mapToModel as mapOne } from './get-mushroom-log/mapToModel';
import { mapToModel as mapPage } from './get-mushroom-logs/mapToModel';
import { mapToModel as mapRetired } from './retire-mushroom-log/mapToModel';
import { mapToModel as mapFruiting } from './start-fruiting-mushroom-log/mapToModel';
import { mapToModel as mapUpdated } from './update-mushroom-log/mapToModel';
import { mapToRequest as toUpdateRequest } from './update-mushroom-log/mapToRequest';

const uuid = '0190a1b2-0000-7000-8000-0000000000a1';
const zoneUuid = '0190a1b2-0000-7000-8000-0000000000b2';
const woodUuid = '0190a1b2-0000-7000-8000-0000000000c3';
const inoculationUuid = '0190a1b2-0000-7000-8000-0000000000d4';
const strainUuid = '0190a1b2-0000-7000-8000-0000000000e5';
const item = {
  '@id': `/api/mushroom_logs/${uuid}`,
  '@type': 'MushroomLog',
  uuid,
  label: 'B-012',
  cutAt: '2026-03-12',
  diameterCm: 15,
  lengthCm: 100,
  notes: null,
  state: 'fruiting',
  zone: zoneUuid,
  woodSpecies: woodUuid,
  inoculation: inoculationUuid,
  strain: strainUuid,
  totalHarvestedGrams: 850,
  harvestCount: 2,
  createdAt: '2026-03-12T08:30:00+00:00',
  updatedAt: '2026-03-13T09:00:00+00:00',
};
const log = {
  id: uuid,
  label: 'B-012',
  // The local midnight of the day, whatever the time zone. Months are 0-based.
  cutAt: new Date(2026, 2, 12),
  diameterCm: 15,
  lengthCm: 100,
  notes: undefined,
  state: 'fruiting',
  zone: { id: zoneUuid },
  woodSpecies: { id: woodUuid },
  inoculation: { id: inoculationUuid, strain: { id: strainUuid } },
  totalHarvestedGrams: 850,
  harvestCount: 2,
  createdAt: new Date('2026-03-12T08:30:00+00:00'),
  updatedAt: new Date('2026-03-13T09:00:00+00:00'),
};

describe('mushroom log responses', () => {
  it.each([
    ['read', mapOne],
    ['created', mapCreated],
    ['changed', mapUpdated],
  ])('a %s log is the front log, its relations given by id', (_, mapToModel) => {
    expect(mapToModel(item)).toStrictEqual(log);
  });

  it('maps each log of a page and keeps its total', () => {
    const page = mapPage({ totalItems: 40, member: [item] });

    expect(page.totalItems).toBe(40);
    expect(page.member).toStrictEqual([log]);
  });

  it('a log with only its label and zone has no other relation, and no harvest', () => {
    const bare = mapOne({
      '@id': item['@id'],
      '@type': item['@type'],
      uuid,
      label: 'B-001',
      zone: zoneUuid,
      state: 'prepared',
      totalHarvestedGrams: 0,
      harvestCount: 0,
    });

    expect(bare).toMatchObject({ state: 'prepared', totalHarvestedGrams: 0, harvestCount: 0 });
    expect(bare.cutAt).toBeUndefined();
    expect(bare.woodSpecies).toBeUndefined();
    expect(bare.inoculation).toBeUndefined();
  });

  it('refuses a log the API gave without its zone, and ignores a state it does not know', () => {
    expect(() => mapOne({ ...item, zone: null })).toThrow('zone');
    expect(mapOne({ ...item, state: 'composting' }).state).toBeUndefined();
  });

  it.each([
    ['fruiting', mapFruiting],
    ['retired', mapRetired],
  ])('a transition gives which log it moved, and to %s', (state, mapToModel) => {
    expect(mapToModel({ ...item, state })).toStrictEqual({ id: uuid, state });
  });
});

describe('mushroom log requests', () => {
  const required = { zone: { id: zoneUuid }, label: 'B-012' };
  const input = {
    ...required,
    woodSpecies: { id: woodUuid },
    // An evening: the day sent is the person's, not UTC's.
    cutAt: new Date(2026, 2, 12, 23, 30),
    diameterCm: 15,
    lengthCm: 100,
    notes: 'Chêne',
  };
  const body = {
    zone: zoneUuid,
    label: 'B-012',
    woodSpecies: woodUuid,
    cutAt: '2026-03-12',
    diameterCm: 15,
    lengthCm: 100,
    notes: 'Chêne',
  };

  it('sends the relations by uuid and the day the tree was cut', () => {
    expect(toCreateRequest(input)).toStrictEqual({ body });
    expect(toUpdateRequest({ id: uuid, input })).toStrictEqual({ path: { uuid }, body });
  });

  it('leaves blank fields out of a creation', () => {
    expect(toCreateRequest({ ...required, notes: undefined })).toStrictEqual({
      body: { zone: zoneUuid, label: 'B-012' },
    });
  });

  it('clears the blank fields on an edit', () => {
    expect(toUpdateRequest({ id: uuid, input: required })).toStrictEqual({
      path: { uuid },
      body: {
        zone: zoneUuid,
        label: 'B-012',
        woodSpecies: null,
        cutAt: null,
        diameterCm: null,
        lengthCm: null,
        notes: null,
      },
    });
  });
});
