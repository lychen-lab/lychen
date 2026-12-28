import { describe, expect, it } from 'vitest';
import { canArchiveIn, canDeleteIn } from './ownerActions';

describe('request owner actions', () => {
  it.each([
    ['draft', false, true],
    ['pending_validation', true, false],
    ['active', true, false],
    ['archived', false, true],
    [undefined, false, false],
  ] as const)('in %s: archive %s, delete %s', (state, archive, remove) => {
    expect(canArchiveIn(state)).toBe(archive);
    expect(canDeleteIn(state)).toBe(remove);
  });
});
