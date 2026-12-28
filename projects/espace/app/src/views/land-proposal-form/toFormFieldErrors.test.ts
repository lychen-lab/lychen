import { describe, expect, it } from 'vitest';
import { toFormFieldErrors } from './toFormFieldErrors';

describe('toFormFieldErrors', () => {
  it('keeps the violations the form has a field for', () => {
    expect(
      toFormFieldErrors({
        title: 'This value should not be blank.',
        activities: 'Unknown activity "stargazing".',
        uuid: 'Not a uuid.',
      }),
    ).toEqual({
      title: 'This value should not be blank.',
      activities: 'Unknown activity "stargazing".',
    });
  });

  it('gives none when there is none', () => {
    expect(toFormFieldErrors({})).toEqual({});
  });
});
