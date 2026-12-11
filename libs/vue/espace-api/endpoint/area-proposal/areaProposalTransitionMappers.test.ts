import { QueryClient } from '@tanstack/vue-query';
import { describe, expect, it, vi } from 'vitest';
import { mapToModel as mapGet } from './get-area-proposal/mapToModel';
import { mapToModel as mapArchive } from './archive-area-proposal/mapToModel';
import { mapToModel as mapPublish } from './publish-area-proposal/mapToModel';
import { mapToModel as mapReject } from './reject-area-proposal/mapToModel';
import { mapToRequest as mapRejectRequest } from './reject-area-proposal/mapToRequest';
import { mapToModel as mapSubmit } from './submit-area-proposal/mapToModel';
import { areaProposalKeys } from './queryKeys';
import { refetchOnConflict } from './upkeep';

const UUID = '0195d0b4-6e4f-7a1c-9d2e-3f4a5b6c7d8e';

function proposal(overrides: Record<string, unknown> = {}) {
  return {
    '@id': `/api/area_proposals/${UUID}`,
    '@type': 'AreaProposal',
    uuid: UUID,
    title: 'Potager',
    description: 'Un grand terrain.',
    surfaceTotal: 300,
    surfaceToShare: 120,
    city: 'Lille',
    altitude: 20,
    place: 'draft',
    rejectionReason: 'Ajoutez des photos.',
    activities: ['gardening'],
    proposerFirstName: 'Camille',
    proposerLastName: 'Martin',
    createdAt: '2026-12-01T10:00:00+00:00',
    archivedAt: null,
    ...overrides,
  };
}

describe('area proposal read and transitions', () => {
  it.each([
    ['get', mapGet],
    ['submit', mapSubmit],
    ['archive', mapArchive],
    ['publish', mapPublish],
    ['reject', mapReject],
  ])('maps the proposal %s gives, with its rejection reason', (_name, map) => {
    expect(map(proposal())).toMatchObject({
      id: UUID,
      state: 'draft',
      rejectionReason: 'Ajoutez des photos.',
      activityCodes: ['gardening'],
      createdAt: new Date('2026-12-01T10:00:00+00:00'),
      archivedAt: undefined,
    });
  });

  it('gives no reason when the API sends none, and no state it does not know', () => {
    const model = mapGet(proposal({ rejectionReason: null, place: 'suspended' }));
    expect(model.rejectionReason).toBeUndefined();
    expect(model.state).toBeUndefined();
  });

  it('sends the rejection reason as the body of the reject transition', () => {
    expect(mapRejectRequest({ id: UUID, input: { rejectionReason: 'Trop vague.' } })).toEqual({
      path: { uuid: UUID },
      body: { rejectionReason: 'Trop vague.' },
    });
  });
});

describe('refetchOnConflict', () => {
  function conflict(status: number) {
    return new Error('409', { cause: { status } });
  }

  it('refetches the proposal and the lists after a 409 only', async () => {
    const queryClient = new QueryClient();
    const invalidate = vi.spyOn(queryClient, 'invalidateQueries').mockResolvedValue();

    expect(refetchOnConflict(queryClient, conflict(422), UUID)).toBeUndefined();
    expect(invalidate).not.toHaveBeenCalled();

    await refetchOnConflict(queryClient, conflict(409), UUID);
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaProposalKeys.detail(UUID) });
    expect(invalidate).toHaveBeenCalledWith({ queryKey: areaProposalKeys.lists() });
  });
});
