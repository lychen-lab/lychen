import { describe, expect, it } from 'vitest';
import { canArchiveIn, canDeleteIn } from './ownerActions';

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
