import { describe, expect, it } from 'vitest';
import { mapToRequest as mapCreateToRequest } from './create-area-proposal/mapToRequest';
import { mapToModel as mapDetailToModel } from './get-area-proposal/mapToModel';
import { mapToModel as mapPageToModel } from './get-area-proposals/mapToModel';
import { mapToRequest as mapUpdateToRequest } from './update-area-proposal/mapToRequest';

const UUID = '0195d0b4-6e4f-7a1c-9d2e-3f4a5b6c7d8e';

const REQUIRED = {
  title: 'Verger',
  description: 'Des pommiers.',
  surfaceTotal: 500,
  surfaceToShare: 200,
  city: 'Lyon',
  altitude: 170,
};

describe('a proposal’s details', () => {
  it('come from the API field by field, its codes held to the front’s', () => {
    const proposal = mapDetailToModel({
      '@id': `/api/area_proposals/${UUID}`,
      '@type': 'AreaProposal',
      uuid: UUID,
      ...REQUIRED,
      postalCode: '69001',
      latitude: 45.77,
      longitude: 4.83,
      distance: 1.2,
      areaType: 'orchard',
      waterAccess: false,
      toolsAvailable: true,
      storageAvailable: null,
      accessibleForReducedMobility: true,
      sunExposure: 'full_sun',
      // A value a newer API may send, which this front does not know.
      soilType: 'volcanic' as never,
      rules: ['Pas de feu.'],
      compensation: 'maintenance',
      availableFrom: '2027-03-01',
      availableUntil: null,
    });

    expect(proposal).toMatchObject({
      postalCode: '69001',
      latitude: 45.77,
      longitude: 4.83,
      distance: 1.2,
      areaType: 'orchard',
      waterAccess: false,
      toolsAvailable: true,
      storageAvailable: undefined,
      accessibleForReducedMobility: true,
      sunExposure: 'full_sun',
      soilType: undefined,
      rules: ['Pas de feu.'],
      compensation: 'maintenance',
      availableFrom: '2027-03-01',
      availableUntil: undefined,
      photos: [],
    });
  });

  it('give a page’s cards their kind, distance and photos', () => {
    const page = mapPageToModel({
      member: [
        {
          '@id': `/api/area_proposals/${UUID}`,
          '@type': 'AreaProposal',
          uuid: UUID,
          ...REQUIRED,
          areaType: 'cellar',
          distance: 3.4,
          photos: [{ id: 'cover', url: 'https://storage.test/cover.jpg' }],
        },
      ],
      totalItems: 1,
    });

    expect(page.member[0]).toMatchObject({
      areaType: 'cellar',
      distance: 3.4,
      photos: [{ id: 'cover', url: 'https://storage.test/cover.jpg', state: 'ready' }],
    });
  });

  it('go to the API as the form gives them: null for unsaid, nothing for left out', () => {
    expect(
      mapCreateToRequest({
        ...REQUIRED,
        postalCode: '69001',
        areaType: null,
        waterAccess: true,
        rules: [],
        availableFrom: '2027-03-01',
      }).body,
    ).toEqual({
      ...REQUIRED,
      activities: [],
      postalCode: '69001',
      areaType: null,
      waterAccess: true,
      rules: [],
      availableFrom: '2027-03-01',
    });

    expect(
      mapUpdateToRequest({ id: UUID, input: { soilType: null, rules: ['Pas de feu.'] } }).body,
    ).toEqual({ soilType: null, rules: ['Pas de feu.'] });
  });
});
