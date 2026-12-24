import { describe, expect, it } from 'vitest';

import { NOT_UNIQUE_CODE } from '@lychen/typescript-api-client/readApiViolations';

import { batchFailure } from './batchFailure';

function refused(...violations: object[]) {
  return new Error('422', { cause: { status: 422, violations } });
}

const taken = { propertyPath: 'label', message: 'Already used.', code: NOT_UNIQUE_CODE };

describe('batchFailure', () => {
  it('says a label is taken', () => {
    expect(batchFailure({ label: 'B-001' }, refused(taken))).toEqual({ reason: 'label_taken' });
  });

  it('gives the API’s words when it refused a log for another reason', () => {
    const error = refused({ propertyPath: 'zone', message: 'Not your zone.' });

    expect(batchFailure({ label: 'B-001' }, error)).toEqual({
      reason: 'refused',
      detail: 'Not your zone.',
    });
  });

  it('tells a log created but not inoculated, whatever the error', () => {
    const created = { label: 'B-001', mushroomLogUuid: 'uuid' };

    expect(batchFailure(created, refused({ propertyPath: 'strain', message: 'No.' }))).toEqual({
      reason: 'not_inoculated',
      detail: 'No.',
    });
    expect(batchFailure(created, new TypeError('Failed to fetch'))).toEqual({
      reason: 'not_inoculated',
      detail: undefined,
    });
  });

  it('falls back to a plain failure without an answer', () => {
    expect(batchFailure({ label: 'B-001' }, new TypeError('Failed to fetch'))).toEqual({
      reason: 'failed',
    });
  });
});
