import {
  LAND_AREA_KIND,
  LAND_AREA_STATE,
} from '@lychen/typescript-front-model-business/land/LandArea';
import { describe, expect, it } from 'vitest';
import { mapToModel as mapPage } from './get-land-areas/mapToModel';

const uuid = '0190a1b2-0000-7000-8000-000000000001';
const land = '0190a1b2-0000-7000-8000-0000000000aa';
const landGreenhouse = '0190a1b2-0000-7000-8000-0000000000bb';
const item = {
  '@id': `/api/land_areas/${uuid}`,
  '@type': 'LandArea',
  uuid,
  name: 'Planche nord',
  description: null,
  kind: 'open_soil' as const,
  state: 'active' as const,
  land,
  landGreenhouse,
  createdAt: '2026-03-12T08:30:00+00:00',
  updatedAt: null,
};
const landArea = {
  id: uuid,
  name: 'Planche nord',
  description: undefined,
  kind: LAND_AREA_KIND.OpenSoil,
  state: LAND_AREA_STATE.Active,
  landId: land,
  landGreenhouseId: landGreenhouse,
  createdAt: new Date('2026-03-12T08:30:00+00:00'),
  updatedAt: undefined,
};

describe('land areas response', () => {
  it('maps each area of a page, its land and its greenhouse as their ids', () => {
    expect(mapPage({ totalItems: 1, member: [item] }).member).toStrictEqual([landArea]);
  });

  it('gives no greenhouse to an area that lies in none', () => {
    expect(
      mapPage({ totalItems: 1, member: [{ ...item, landGreenhouse: null }] }).member,
    ).toStrictEqual([{ ...landArea, landGreenhouseId: undefined }]);
  });
});
