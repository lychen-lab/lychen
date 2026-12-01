import { describe, expect, it } from 'vitest';
import { mapToModel as mapPage } from './get-harvests/mapToModel';

const uuid = '0190a1b2-0000-7000-8000-0000000000a1';
const logUuid = '0190a1b2-0000-7000-8000-0000000000b2';
const item = {
  '@id': `/api/harvests/${uuid}`,
  '@type': 'Harvest',
  uuid,
  mushroomLog: logUuid,
  harvestedAt: '2026-05-20',
  weightGrams: 850,
  notes: 'Beaux chapeaux',
  createdAt: '2026-05-20T18:00:00+00:00',
  updatedAt: '2026-05-20T18:00:00+00:00',
};

describe('harvest responses', () => {
  it('maps each harvest of a page to the front harvest, its log given by id, and keeps its total', () => {
    const page = mapPage({ totalItems: 3, member: [item] });

    expect(page.totalItems).toBe(3);
    expect(page.member).toStrictEqual([
      {
        id: uuid,
        mushroomLog: { id: logUuid },
        // The local midnight of the day, whatever the time zone. Months are 0-based.
        harvestedAt: new Date(2026, 4, 20),
        weightGrams: 850,
        notes: 'Beaux chapeaux',
        createdAt: new Date('2026-05-20T18:00:00+00:00'),
      },
    ]);
  });

  it('refuses a harvest without its day or its weight', () => {
    expect(() => mapPage({ member: [{ ...item, harvestedAt: null }] })).toThrow('harvest day');
    expect(() => mapPage({ member: [{ ...item, weightGrams: null }] })).toThrow('harvest weight');
  });
});
