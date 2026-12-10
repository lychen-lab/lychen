import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';

import { inoculationFormInitialValues, inoculationFormSchema } from './inoculationFormSchema';

const schema = inoculationFormSchema((key) => key);

describe('inoculationFormSchema', () => {
  beforeEach(() => {
    vi.useFakeTimers();
    vi.setSystemTime(new Date(2026, 2, 12, 8, 0));
  });

  afterEach(() => {
    vi.useRealTimers();
  });

  it('starts on dowels and today, and asks for a strain', () => {
    const initial = inoculationFormInitialValues();

    expect(initial).toMatchObject({ method: 'dowels', inoculatedAt: '2026-03-12' });
    expect(schema.safeParse(initial).error?.issues.map((issue) => issue.message)).toEqual([
      'strain_required',
    ]);
  });

  it('gives the strain by its id, the local day, and none for a blank quantity or notes', () => {
    expect(schema.parse({ ...inoculationFormInitialValues(), strain: 's1' })).toStrictEqual({
      strain: { id: 's1' },
      method: 'dowels',
      inoculatedAt: new Date(2026, 2, 12),
      quantity: undefined,
      notes: undefined,
    });
  });

  it('takes a day long ago, not one after today, and a quantity of 1 or more', () => {
    const values = { ...inoculationFormInitialValues(), strain: 's1', quantity: 40 };

    expect(schema.safeParse({ ...values, inoculatedAt: '2025-03-12' }).success).toBe(true);
    expect(
      schema
        .safeParse({ ...values, inoculatedAt: '2026-03-13', quantity: 0 })
        .error?.issues.map((issue) => issue.message),
    ).toEqual(['day_in_future', 'quantity_invalid']);
  });
});
