import { describe, expect, it } from 'vitest';
import { LAND_REQUEST_TEXT_MAX_LENGTH, landRequestFormSchema } from './landRequestFormSchema';

const schema = landRequestFormSchema((key) => key);

const valid = {
  title: ' Un coin de potager ',
  description: ' Pour des tomates. ',
  minimalSurfaceRequested: 30,
  city: ' Lille ',
  activityCodes: ['gardening'],
};

function firstMessage(values: Record<string, unknown>) {
  return schema.safeParse(values).error?.issues[0]?.message;
}

describe('landRequestFormSchema', () => {
  it('gives the input to send, its texts trimmed', () => {
    expect(schema.parse(valid)).toStrictEqual({
      title: 'Un coin de potager',
      description: 'Pour des tomates.',
      minimalSurfaceRequested: 30,
      city: 'Lille',
      activityCodes: ['gardening'],
    });
  });

  it('takes no activity as none chosen', () => {
    const { activityCodes: _, ...withoutActivities } = valid;
    expect(schema.parse(withoutActivities).activityCodes).toEqual([]);
  });

  it('asks for every text, of at most the length the API takes', () => {
    expect(firstMessage({ ...valid, title: '  ' })).toBe('title_required');
    expect(firstMessage({ ...valid, description: '' })).toBe('description_required');
    expect(firstMessage({ ...valid, city: undefined })).toBe('city_required');
    expect(firstMessage({ ...valid, title: 'a'.repeat(LAND_REQUEST_TEXT_MAX_LENGTH + 1) })).toBe(
      'too_long',
    );
  });

  it('asks for a whole positive minimal surface', () => {
    expect(firstMessage({ ...valid, minimalSurfaceRequested: undefined })).toBe(
      'minimal_surface_required',
    );
    expect(firstMessage({ ...valid, minimalSurfaceRequested: 0 })).toBe('surface_invalid');
    expect(firstMessage({ ...valid, minimalSurfaceRequested: 2.5 })).toBe('surface_invalid');
  });
});
