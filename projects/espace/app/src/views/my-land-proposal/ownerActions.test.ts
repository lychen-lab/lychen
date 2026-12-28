import { describe, expect, it } from 'vitest';
import { actionErrorKey, canArchiveIn, canDeleteIn, deletionErrorKey } from './ownerActions';

describe('owner actions', () => {
  it.each([
    ['draft', false, true],
    ['verification', true, false],
    ['published', true, false],
    ['archived', false, true],
    [undefined, false, false],
  ] as const)('in %s: archive %s, delete %s', (state, archive, remove) => {
    expect(canArchiveIn(state)).toBe(archive);
    expect(canDeleteIn(state)).toBe(remove);
  });
});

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

describe('deletionErrorKey', () => {
  it.each([
    [409, 'has_contacts'],
    [404, 'not_yours'],
    [undefined, 'error'],
  ] as const)('words a %s as %s', (status, key) => {
    expect(deletionErrorKey(status)).toBe(key);
  });
});
