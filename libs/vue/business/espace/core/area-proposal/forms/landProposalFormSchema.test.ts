import { describe, expect, it } from 'vitest';
import { LAND_PROPOSAL_TEXT_MAX_LENGTH, landProposalFormSchema } from './landProposalFormSchema';

const schema = landProposalFormSchema((key) => key);

const valid = {
  title: ' Potager ensoleillé ',
  description: ' Un grand terrain. ',
  surfaceTotal: 300,
  surfaceToShare: 120,
  city: ' Lille ',
  altitude: -2,
  activities: ['gardening'],
};

function firstMessage(values: Record<string, unknown>) {
  return schema.safeParse(values).error?.issues[0]?.message;
}

describe('landProposalFormSchema', () => {
  it('gives the input to send, its texts trimmed', () => {
    expect(schema.parse(valid)).toStrictEqual({
      title: 'Potager ensoleillé',
      description: 'Un grand terrain.',
      surfaceTotal: 300,
      surfaceToShare: 120,
      city: 'Lille',
      altitude: -2,
      activities: ['gardening'],
      // The details left out are unsaid.
      postalCode: null,
      areaType: null,
      sunExposure: null,
      soilType: null,
      compensation: null,
      waterAccess: null,
      toolsAvailable: null,
      storageAvailable: null,
      accessibleForReducedMobility: null,
      rules: [],
      availableFrom: null,
      availableUntil: null,
    });
  });

  it('takes the details, and leaves out a code it does not know', () => {
    expect(
      schema.parse({
        ...valid,
        postalCode: ' 59000 ',
        areaType: 'greenhouse',
        soilType: 'moon_dust',
        waterAccess: 'no',
        rules: 'Pas de feu.\n',
        availableFrom: '2027-03-01',
        availableUntil: '2027-03-01',
      }),
    ).toMatchObject({
      postalCode: '59000',
      areaType: 'greenhouse',
      soilType: null,
      waterAccess: false,
      rules: ['Pas de feu.'],
      availableFrom: '2027-03-01',
      availableUntil: '2027-03-01',
    });
  });

  it('refuses more than 20 rules', () => {
    const rules = Array.from({ length: 21 }, (_, index) => `Règle ${index}`).join('\n');
    expect(schema.safeParse({ ...valid, rules }).success).toBe(false);
  });

  it('refuses a rule too long, on the field that holds them all', () => {
    const rule = 'a'.repeat(LAND_PROPOSAL_TEXT_MAX_LENGTH);
    expect(schema.safeParse({ ...valid, rules: rule }).success).toBe(true);

    const { error } = schema.safeParse({ ...valid, rules: `Pas de feu.\n${rule}a` });

    // Not `['rules', 1]`: the form has no such field, and would say nothing.
    expect(error?.issues.map(({ path, message }) => ({ path, message }))).toEqual([
      { path: ['rules'], message: 'too_long' },
    ]);
  });

  it('takes no activity as none chosen', () => {
    const { activities: _, ...withoutActivities } = valid;
    expect(schema.parse(withoutActivities).activities).toEqual([]);
  });

  it('asks for every text, of at most the length the API takes', () => {
    expect(firstMessage({ ...valid, title: '  ' })).toBe('title_required');
    expect(firstMessage({ ...valid, description: '' })).toBe('description_required');
    expect(firstMessage({ ...valid, city: undefined })).toBe('city_required');
    expect(
      schema.safeParse({ ...valid, city: 'a'.repeat(LAND_PROPOSAL_TEXT_MAX_LENGTH) }).success,
    ).toBe(true);
    expect(firstMessage({ ...valid, title: 'a'.repeat(LAND_PROPOSAL_TEXT_MAX_LENGTH + 1) })).toBe(
      'too_long',
    );
  });

  it('asks for whole positive surfaces and a whole altitude', () => {
    expect(firstMessage({ ...valid, surfaceTotal: undefined })).toBe('surface_total_required');
    expect(firstMessage({ ...valid, surfaceToShare: 0 })).toBe('surface_invalid');
    expect(firstMessage({ ...valid, surfaceTotal: 12.5 })).toBe('surface_invalid');
    expect(firstMessage({ ...valid, altitude: undefined })).toBe('altitude_required');
    expect(firstMessage({ ...valid, altitude: 10.5 })).toBe('altitude_invalid');
  });
});
