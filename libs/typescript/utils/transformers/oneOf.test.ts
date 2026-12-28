import { describe, expect, it } from 'vitest';

import { oneOf } from './oneOf';

const STATE = { Draft: 'draft', Published: 'published' } as const;

describe('oneOf', () => {
  it('gives a value the constants hold', () => {
    expect(oneOf(STATE, 'published')).toBe('published');
  });

  it.each(['archived', 'Draft', '', null, undefined])('gives undefined for %j', (value) => {
    expect(oneOf(STATE, value)).toBeUndefined();
  });
});
