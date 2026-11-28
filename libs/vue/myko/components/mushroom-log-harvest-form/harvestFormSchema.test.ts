import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';

import { harvestFormSchema } from './harvestFormSchema';

const schema = harvestFormSchema((key) => key);

function messages(values: Record<string, unknown>): string[] | undefined {
  return schema.safeParse(values).error?.issues.map((issue) => issue.message);
}

describe('harvestFormSchema', () => {
  beforeEach(() => {
    vi.useFakeTimers();
    vi.setSystemTime(new Date(2026, 2, 12, 23, 30));
  });

  afterEach(() => {
    vi.useRealTimers();
  });

  it('gives the weight and the local day, and no notes when they are blank', () => {
    expect(schema.parse({ weightGrams: 850, harvestedAt: '2026-03-12', notes: ' ' })).toStrictEqual(
      {
        weightGrams: 850,
        harvestedAt: new Date(2026, 2, 12),
        notes: undefined,
      },
    );
  });

  it('asks for a weight in whole grams, of 1 or more', () => {
    expect(messages({ harvestedAt: '2026-03-12' })).toEqual(['weight_required']);
    expect(messages({ weightGrams: 0, harvestedAt: '2026-03-12' })).toEqual(['weight_invalid']);
    expect(messages({ weightGrams: 12.5, harvestedAt: '2026-03-12' })).toEqual(['weight_invalid']);
  });

  it('asks for a day, today at the latest', () => {
    expect(messages({ weightGrams: 5, harvestedAt: '' })).toEqual(['day_required']);
    expect(messages({ weightGrams: 5, harvestedAt: '2026-02-31' })).toEqual(['day_required']);
    expect(messages({ weightGrams: 5, harvestedAt: '2026-03-13' })).toEqual(['day_in_future']);
    expect(messages({ weightGrams: 5, harvestedAt: '2025-10-01' })).toBeUndefined();
  });
});
