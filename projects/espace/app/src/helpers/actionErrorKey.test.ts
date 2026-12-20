import { describe, expect, it } from 'vitest';
import { actionErrorKey } from './actionErrorKey';

describe('actionErrorKey', () => {
  it.each([
    [409, 'conflict'],
    [404, 'not_yours'],
    [500, 'error'],
    [undefined, 'error'],
  ] as const)('words a %s as %s', (status, key) => {
    expect(actionErrorKey(status)).toBe(key);
  });
});
