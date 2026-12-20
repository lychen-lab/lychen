import { describe, expect, it } from 'vitest';
import { toFormFieldErrors } from './toFormFieldErrors';

describe('toFormFieldErrors', () => {
  it('puts each violation on its field, under the front’s name', () => {
    expect(
      toFormFieldErrors({
        title: 'This value should not be blank.',
        activities: 'Unknown activity "stargazing".',
        uuid: 'Not a uuid.',
      }),
    ).toEqual({
      title: 'This value should not be blank.',
      activityCodes: 'Unknown activity "stargazing".',
    });
  });

  it('puts a rule’s violation on the rules, and the details on theirs', () => {
    expect(
      toFormFieldErrors({
        'rules[2]': 'This value is too long.',
        postalCode: 'A postal code is 5 digits.',
        availableUntil: 'This value should be greater than or equal to 2027-03-01.',
      }),
    ).toEqual({
      rules: 'This value is too long.',
      postalCode: 'A postal code is 5 digits.',
      availableUntil: 'This value should be greater than or equal to 2027-03-01.',
    });
  });

  it('gives none when there is none', () => {
    expect(toFormFieldErrors({})).toEqual({});
  });
});
