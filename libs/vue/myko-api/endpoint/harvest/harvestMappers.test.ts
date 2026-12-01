import { describe, expect, it } from 'vitest';
import { mapToModel as mapCreated } from './create-harvest/mapToModel';
import { mapToRequest as toCreateRequest } from './create-harvest/mapToRequest';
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

describe('created harvest', () => {
  it('is the front harvest, its log given by id', () => {
    expect(mapCreated(item)).toStrictEqual({
      id: uuid,
      mushroomLog: { id: logUuid },
      harvestedAt: new Date(2026, 4, 20),
      weightGrams: 850,
      notes: 'Beaux chapeaux',
      createdAt: new Date('2026-05-20T18:00:00+00:00'),
    });
    expect(() => mapCreated({ ...item, weightGrams: null })).toThrow('harvest weight');
  });

  it("is sent with its log, the person's day and no blank notes", () => {
    // An evening: the day sent is the person's, not UTC's.
    const harvestedAt = new Date(2026, 4, 20, 23, 30);

    expect(
      toCreateRequest({ mushroomLogId: logUuid, input: { harvestedAt, weightGrams: 850 } }),
    ).toStrictEqual({
      body: { mushroomLog: logUuid, harvestedAt: '2026-05-20', weightGrams: 850 },
    });
    expect(
      toCreateRequest({
        mushroomLogId: logUuid,
        input: { harvestedAt, weightGrams: 850, notes: 'Beaux chapeaux' },
      }).body.notes,
    ).toBe('Beaux chapeaux');
  });
});
