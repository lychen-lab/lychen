import { describe, expect, it } from 'vitest';
import { toFormFieldErrors } from './toFormFieldErrors';

describe('toFormFieldErrors', () => {
  it('keeps the violations the form has a field for', () => {
    expect(
      toFormFieldErrors({
        minimalSurfaceRequested: 'This value should be positive.',
        activities: 'Unknown activity.',
        place: 'Not a field of the form.',
      }),
    ).toEqual({
      minimalSurfaceRequested: 'This value should be positive.',
      activities: 'Unknown activity.',
    });
  });
});
