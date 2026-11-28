import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';

import { MUSHROOM_LOG_BATCH_NUMBERING_BOUNDS as BOUNDS } from '@lychen/typescript-front-model-business/mushroom/MushroomLogBatchLabels';

import {
  inoculationFormInitialValues,
  inoculationFormSchema,
} from '../mushroom-log-inoculation-form/inoculationFormSchema';
import { mushroomLogBatchFormSchema } from './mushroomLogBatchFormSchema';

const schema = mushroomLogBatchFormSchema(
  (key) => key,
  inoculationFormSchema((key) => key),
);

const VALUES = {
  prefix: 'B-',
  startNumber: 1,
  count: 40,
  digits: 3,
  zone: 'z1',
  woodSpecies: null,
};

function messages(values: Record<string, unknown>): string[] | undefined {
  return schema.safeParse({ ...VALUES, ...values }).error?.issues.map((issue) => issue.message);
}

describe('mushroomLogBatchFormSchema', () => {
  beforeEach(() => {
    vi.useFakeTimers();
    vi.setSystemTime(new Date(2026, 2, 12, 8, 0));
  });

  afterEach(() => {
    vi.useRealTimers();
  });

  it('gives the numbering and the zone, without wood species nor inoculation', () => {
    expect(schema.parse(VALUES)).toEqual({
      ...VALUES,
      zone: { id: 'z1' },
      woodSpecies: undefined,
      inoculation: undefined,
    });
  });

  it('gives the inoculation every log gets, without any log', () => {
    const input = schema.parse({ ...VALUES, inoculation: inoculationFormInitialValues('s1') });

    expect(input.inoculation).toEqual({
      strain: { id: 's1' },
      method: 'dowels',
      inoculatedAt: new Date(2026, 2, 12),
      quantity: undefined,
      notes: undefined,
    });
  });

  it('checks the inoculation only when there is one', () => {
    expect(messages({ inoculation: inoculationFormInitialValues() })).toEqual(['strain_required']);
  });

  it('takes the numbering within its bounds only', () => {
    expect(messages({ startNumber: 0, count: BOUNDS.count.max, digits: BOUNDS.digits.max })).toBe(
      undefined,
    );
    expect(messages({ count: undefined })).toEqual(['count_required']);
    expect(messages({ startNumber: -1, count: BOUNDS.count.max + 1, digits: 0 })).toEqual([
      'start_invalid',
      'count_invalid',
      'digits_invalid',
    ]);
    expect(messages({ count: 2.5, zone: '' })).toEqual(['count_invalid', 'zone_required']);
  });
});
