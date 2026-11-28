import { describe, expect, it } from 'vitest';

import { strainFormSchema } from './strainFormSchema';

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
});
