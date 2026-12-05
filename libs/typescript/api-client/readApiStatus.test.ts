import { describe, expect, it } from 'vitest';

import { readApiStatus } from './readApiStatus';

describe('readApiStatus', () => {
  it('reads the status of the answer the client kept as the cause', () => {
    const error = new Error('https://api/zones/6a1c: 409 Conflict', {
      cause: { status: 409, detail: 'A zone that holds mushroom logs cannot be deleted.' },
    });

    expect(readApiStatus(error)).toBe(409);
  });

  it.each([
    ['a network failure', new TypeError('Failed to fetch')],
    ['an answer that is not JSON', new Error('502', { cause: '<html>Bad gateway</html>' })],
    ['an answer without a status', new Error('500', { cause: { detail: 'Oops' } })],
    ['something that is not an error', 'nope'],
  ])('gives nothing for %s', (_label, error) => {
    expect(readApiStatus(error)).toBeUndefined();
  });
});
