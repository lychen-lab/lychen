import { describe, expect, it } from 'vitest';

import { ZONE_NAME_MAX_LENGTH, zoneFormSchema } from './zoneFormSchema';

const schema = zoneFormSchema((key) => key);

describe('zoneFormSchema', () => {
  it('gives the trimmed name, and no description when it is left blank', () => {
    expect(schema.parse({ name: ' Sous-bois ', description: '  ' })).toStrictEqual({
      name: 'Sous-bois',
      description: undefined,
    });
  });

  it('asks for a name of at most the length the API takes', () => {
    expect(schema.safeParse({ name: '  ', description: '' }).error?.issues[0]?.message).toBe(
      'name_required',
    );
    expect(schema.safeParse({ name: 'a'.repeat(ZONE_NAME_MAX_LENGTH) }).success).toBe(true);
    expect(
      schema.safeParse({ name: 'a'.repeat(ZONE_NAME_MAX_LENGTH + 1) }).error?.issues[0]?.message,
    ).toBe('name_too_long');
  });
});
