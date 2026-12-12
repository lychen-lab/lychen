import { LAND_INTERACTION_MODE } from '@lychen/typescript-front-model-business/land/LandInteractionMode';
import { LAND_PROPOSAL_STATE } from '@lychen/typescript-front-model-business/land/LandProposal';
import { LAND_SHARING_CONDITION } from '@lychen/typescript-front-model-business/land/LandSharingCondition';
import { describe, expect, it } from 'vitest';
import { mapToModel as mapPage } from './get-land-proposals/mapToModel';
import { mapToModel as mapPublicPage } from './get-public-land-proposals/mapToModel';

const uuid = '0190a1b2-0000-7000-8000-000000000001';
const item = {
  '@id': `/api/land_proposals/${uuid}`,
  '@type': 'LandProposal',
  uuid,
  title: 'Un potager à partager',
  state: 'published' as const,
  landName: 'Le Clos',
  landSurface: 120,
  landAltitude: null,
  landCity: 'Lille',
  preferredInteractionMode: 'together' as const,
  sharingConditions: ['gardening' as const],
  expirationDate: '2026-03-20T00:00:00+00:00',
};

describe('land proposals responses', () => {
  it.each([
    ["a land's", mapPage],
    ['the public', mapPublicPage],
  ])('%s page gathers what the API gives of the land, its dates as Dates', (_, mapToModel) => {
    expect(mapToModel({ totalItems: 1, member: [item] }).member).toStrictEqual([
      {
        id: uuid,
        title: 'Un potager à partager',
        description: undefined,
        state: LAND_PROPOSAL_STATE.Published,
        land: { id: undefined, name: 'Le Clos', surface: 120, altitude: undefined },
        city: 'Lille',
        preferredInteractionMode: LAND_INTERACTION_MODE.Together,
        sharingConditions: [LAND_SHARING_CONDITION.Gardening],
        expirationDate: new Date('2026-03-20T00:00:00+00:00'),
        publishedAt: undefined,
        createdAt: undefined,
      },
    ]);
  });
});
