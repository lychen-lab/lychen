import { INOCULATION_METHOD } from '@lychen/typescript-front-model-business/mushroom/Inoculation';
import { describe, expect, it } from 'vitest';
import { mapToModel as mapCreated } from './create-inoculation/mapToModel';
import { mapToRequest as toCreateRequest } from './create-inoculation/mapToRequest';
import { mapToModel as mapOne } from './get-inoculation/mapToModel';
import { mapToModel as mapUpdated } from './update-inoculation/mapToModel';
import { mapToRequest as toUpdateRequest } from './update-inoculation/mapToRequest';

const uuid = '0190a1b2-0000-7000-8000-0000000000a1';
const logUuid = '0190a1b2-0000-7000-8000-0000000000b2';
const strainUuid = '0190a1b2-0000-7000-8000-0000000000c3';
const item = {
  '@id': `/api/inoculations/${uuid}`,
  '@type': 'Inoculation',
  uuid,
  mushroomLog: logUuid,
  strain: strainUuid,
  inoculatedAt: '2026-03-12',
  method: 'dowels',
  quantity: 30,
  notes: null,
  createdAt: '2026-03-12T08:30:00+00:00',
  updatedAt: '2026-03-13T09:00:00+00:00',
};

describe('inoculation responses', () => {
  it.each([
    ['read', mapOne],
    ['created', mapCreated],
    ['changed', mapUpdated],
  ])('a %s inoculation is the front inoculation, its relations given by id', (_, mapToModel) => {
    expect(mapToModel(item)).toStrictEqual({
      id: uuid,
      mushroomLog: { id: logUuid },
      strain: { id: strainUuid },
      // The local midnight of the day, whatever the time zone. Months are 0-based.
      inoculatedAt: new Date(2026, 2, 12),
      method: 'dowels',
      quantity: 30,
      notes: undefined,
      createdAt: new Date('2026-03-12T08:30:00+00:00'),
      updatedAt: new Date('2026-03-13T09:00:00+00:00'),
    });
  });

  it('refuses an inoculation without its day, and ignores a method it does not know', () => {
    expect(() => mapCreated({ ...item, inoculatedAt: null })).toThrow('inoculation day');
    expect(mapCreated({ ...item, method: 'totem' }).method).toBeUndefined();
  });
});

describe('inoculation requests', () => {
  const input = {
    strain: { id: strainUuid },
    // An evening: the day sent is the person's, not UTC's.
    inoculatedAt: new Date(2026, 2, 12, 23, 30),
    method: INOCULATION_METHOD.Dowels,
  };
  const body = { strain: strainUuid, inoculatedAt: '2026-03-12', method: 'dowels' };

  it('sends the log, the strain and the day, and leaves blank fields out of a creation', () => {
    expect(toCreateRequest({ mushroomLogId: logUuid, input })).toStrictEqual({
      body: { mushroomLog: logUuid, ...body },
    });
  });

  it('keeps its log on an edit, and clears the blank fields', () => {
    expect(toUpdateRequest({ id: uuid, input })).toStrictEqual({
      path: { uuid },
      body: { ...body, quantity: null, notes: null },
    });
  });
});
