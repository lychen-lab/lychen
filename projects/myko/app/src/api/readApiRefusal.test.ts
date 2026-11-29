import { describe, expect, it } from 'vitest';

import { readApiRefusal } from './readApiRefusal';

describe('readApiRefusal', () => {
  it('reads the status and the detail of the answer the client kept as the cause', () => {
    const error = new Error('https://api/zones/6a1c: 409 Conflict', {
      cause: { status: 409, detail: 'A zone that holds mushroom logs cannot be deleted.' },
    });

    expect(readApiRefusal(error)).toEqual({
      status: 409,
      detail: 'A zone that holds mushroom logs cannot be deleted.',
    });
  });

  it.each([
    ['a network failure', new TypeError('Failed to fetch')],
    ['an answer that is not JSON', new Error('502', { cause: '<html>Bad gateway</html>' })],
    ['something that is not an error', 'nope'],
  ])('gives nothing for %s', (_label, error) => {
    expect(readApiRefusal(error)).toEqual({});
  });

  it('ignores a status or a detail of another type', () => {
    const error = new Error('422', { cause: { status: '422', detail: 42 } });

    expect(readApiRefusal(error)).toEqual({ status: undefined, detail: undefined });
  });
});
