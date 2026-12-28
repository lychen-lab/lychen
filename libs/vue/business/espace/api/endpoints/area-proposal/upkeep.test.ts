import { QueryClient } from '@tanstack/vue-query';
import { describe, expect, it, vi } from 'vitest';
import { areaProposalKeys } from './queryKeys';
import { refetchOnConflict } from './upkeep';

const UUID = '0195d0b4-6e4f-7a1c-9d2e-3f4a5b6c7d8e';

describe('refetchOnConflict', () => {
  function failure(status: number) {
    return new Error(String(status), { cause: { status } });
  }

  it('refetches the proposal and the lists after a 409 only', async () => {
    const queryClient = new QueryClient();
    const invalidate = vi.spyOn(queryClient, 'invalidateQueries').mockResolvedValue();

    expect(refetchOnConflict(queryClient, failure(422), UUID)).toBeUndefined();
    expect(invalidate).not.toHaveBeenCalled();

    await refetchOnConflict(queryClient, failure(409), UUID);
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaProposalKeys.detail(UUID) });
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaProposalKeys.lists() });
  });
});
