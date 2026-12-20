import { describe, expect, it } from 'vitest';
import { toFormFieldErrors } from './toFormFieldErrors';

describe('toFormFieldErrors', () => {
  it('puts each violation on its field, under the front’s name', () => {
    expect(
      toFormFieldErrors({
        minimalSurfaceRequested: 'This value should be positive.',
        activities: 'Unknown activity.',
        place: 'Not a field of the form.',
      }),
    ).toEqual({
      minimalSurfaceRequested: 'This value should be positive.',
      activityCodes: 'Unknown activity.',
    });
  });
});
