import { describe, expect, it } from 'vitest';

import { mushroomLogFormSchema } from './mushroomLogFormSchema';

const schema = mushroomLogFormSchema((key) => key);

const BLANK = {
  woodSpecies: null,
  cutAt: '',
  diameterCm: undefined,
  lengthCm: undefined,
  notes: '',
};

describe('mushroomLogFormSchema', () => {
  it('gives every field, as none when left blank, so that an edit can clear it', () => {
    expect(schema.parse({ label: ' B-012 ', zone: 'z1', ...BLANK })).toStrictEqual({
      label: 'B-012',
      zone: { id: 'z1' },
      woodSpecies: undefined,
      cutAt: undefined,
      diameterCm: undefined,
      lengthCm: undefined,
      notes: undefined,
    });
  });

  it('reads the cutting day as a local day', () => {
    const input = schema.parse({
      label: 'B-1',
      zone: 'z1',
      woodSpecies: 'w1',
      cutAt: '2026-03-12',
      diameterCm: 12,
      lengthCm: 100,
      notes: 'Chêne du bas',
    });

    expect(input.woodSpecies).toEqual({ id: 'w1' });
    expect(input.cutAt).toEqual(new Date(2026, 2, 12));
  });

  it('asks for a label, a zone and sizes in whole centimetres of 1 or more', () => {
    const issues = schema.safeParse({
      ...BLANK,
      label: ' ',
      zone: '',
      diameterCm: 0,
      lengthCm: 80.5,
    }).error?.issues;

    expect(issues?.map((issue) => [issue.path[0], issue.message])).toEqual([
      ['label', 'label_required'],
      ['zone', 'zone_required'],
      ['diameterCm', 'size_invalid'],
      ['lengthCm', 'size_invalid'],
    ]);
  });
});
