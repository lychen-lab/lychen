import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { useCloseToExpire } from './useCloseToExpire';

describe('useCloseToExpire', () => {
  beforeEach(() => {
    vi.useFakeTimers({ now: new Date(2026, 2, 10, 18, 0) });
  });

  afterEach(() => {
    vi.useRealTimers();
  });

  it.each([
    ['yesterday', new Date(2026, 2, 9, 23, 59), false],
    ['earlier today', new Date(2026, 2, 10, 8, 0), true],
    ['in three days', new Date(2026, 2, 13, 23, 59), true],
    ['in four days', new Date(2026, 2, 14, 0, 0), false],
  ])('expiring %s', (_, expirationDate, expected) => {
    expect(useCloseToExpire(expirationDate).isCloseToExpire.value).toBe(expected);
  });

  it('is not close without a date', () => {
    expect(useCloseToExpire().isCloseToExpire.value).toBe(false);
  });
});
