import { describe, expect, it } from 'vitest';

import { STRAIN_TEXT_MAX_LENGTH, strainFormSchema } from './strainFormSchema';

const schema = strainFormSchema((key) => key);

describe('strainFormSchema', () => {
  it('gives the species by its id and the trimmed texts, none for a blank one', () => {
    expect(
      schema.parse({ fungusSpecies: 'f1', name: ' M3782 ', supplier: '', notes: ' ok ' }),
    ).toStrictEqual({
      fungusSpecies: { id: 'f1' },
      name: 'M3782',
      supplier: undefined,
      notes: 'ok',
    });
  });

  it('asks for a species and a name', () => {
    const issues = schema.safeParse({ fungusSpecies: '', name: ' ' }).error?.issues;

    expect(issues?.map((issue) => issue.message)).toEqual(['species_required', 'name_required']);
  });

  it('takes a name and a supplier up to the length the API takes, and no more', () => {
    const longest = 'a'.repeat(STRAIN_TEXT_MAX_LENGTH);
    const base = { fungusSpecies: 'f1' };

    expect(schema.safeParse({ ...base, name: longest, supplier: longest }).success).toBe(true);

    const tooLong = longest + 'a';
    const issues = schema.safeParse({ ...base, name: tooLong, supplier: tooLong }).error?.issues;

    expect(issues?.map((issue) => issue.message)).toEqual(['name_too_long', 'supplier_too_long']);
  });
});
