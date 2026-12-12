import { LAND_INTERACTION_MODE } from '@lychen/typescript-front-model-business/land/LandInteractionMode';
import { LAND_REQUEST_STATE } from '@lychen/typescript-front-model-business/land/LandRequest';
import { LAND_SHARING_CONDITION } from '@lychen/typescript-front-model-business/land/LandSharingCondition';
import { describe, expect, it } from 'vitest';
import { mapToModel as mapPublicPage } from './get-public-land-requests/mapToModel';

const uuid = '0190a1b2-0000-7000-8000-000000000001';
const item = {
  '@id': `/api/land_requests/${uuid}`,
  '@type': 'LandRequest',
  uuid,
  title: 'Cherche un bout de jardin',
  state: 'published' as const,
  preferredInteractionMode: 'together' as const,
  sharingConditions: ['gardening' as const],
  expirationDate: '2026-03-20T00:00:00+00:00',
  publishedAt: '2026-03-12T08:30:00+00:00',
};
const landRequest = {
  id: uuid,
  title: 'Cherche un bout de jardin',
  message: undefined,
  state: LAND_REQUEST_STATE.Published,
  preferredInteractionMode: LAND_INTERACTION_MODE.Together,
  sharingConditions: [LAND_SHARING_CONDITION.Gardening],
  expirationDate: new Date('2026-03-20T00:00:00+00:00'),
  publishedAt: new Date('2026-03-12T08:30:00+00:00'),
  createdAt: undefined,
};

describe('public land requests response', () => {
  it('maps each request of a page, its dates as Dates', () => {
    expect(mapPublicPage({ totalItems: 1, member: [item] }).member).toStrictEqual([landRequest]);
  });

  it('leaves out a sharing condition the front does not know yet', () => {
    const sharingConditions = [
      'moon_gazing',
      ...item.sharingConditions,
    ] as typeof item.sharingConditions;

    expect(
      mapPublicPage({ totalItems: 1, member: [{ ...item, sharingConditions }] }).member,
    ).toStrictEqual([landRequest]);
  });
});
