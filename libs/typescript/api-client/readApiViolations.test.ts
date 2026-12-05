import { describe, expect, it } from 'vitest';

import { NOT_UNIQUE_CODE, readApiFieldErrors, readApiViolations } from './readApiViolations';

function refused(violations: unknown) {
  return new Error('https://api/mushroom_logs: 422 Unprocessable Content', {
    cause: { status: 422, violations },
  });
}

describe('readApiViolations', () => {
  it('reads the violations of a 422', () => {
    const violation = { propertyPath: 'zone', message: 'Not your zone.', code: 'x' };

    expect(readApiViolations(refused([violation, { message: 'no field' }]))).toEqual([violation]);
  });

  it.each([
    ['a network failure', new TypeError('Failed to fetch')],
    ['an answer without violations', new Error('409', { cause: { status: 409 } })],
    ['something that is not an error', 'nope'],
  ])('gives none for %s', (_label, error) => {
    expect(readApiViolations(error)).toEqual([]);
  });
});

describe('readApiFieldErrors', () => {
  const error = refused([
    { propertyPath: 'label', message: 'You already have this label.', code: NOT_UNIQUE_CODE },
    { propertyPath: 'diameterCm', message: 'Trop grand.', code: 'too-high' },
    { propertyPath: 'diameterCm', message: 'Encore.' },
  ]);

  it('gives the first message of each field, in the API’s words', () => {
    expect(readApiFieldErrors(error)).toEqual({
      label: 'You already have this label.',
      diameterCm: 'Trop grand.',
    });
  });

  it('words the rules it is given by code in the person’s language', () => {
    expect(readApiFieldErrors(error, { [NOT_UNIQUE_CODE]: 'Étiquette déjà prise.' })).toEqual({
      label: 'Étiquette déjà prise.',
      diameterCm: 'Trop grand.',
    });
  });
});
