import { describe, expect, it } from 'vitest';
import { mapToModel as mapPage } from './get-land-greenhouses/mapToModel';

const uuid = '0190a1b2-0000-7000-8000-000000000001';
const land = '0190a1b2-0000-7000-8000-0000000000aa';
const landArea = '0190a1b2-0000-7000-8000-0000000000bb';
const item = {
  '@id': `/api/land_greenhouses/${uuid}`,
  '@type': 'LandGreenhouse',
  uuid,
  name: 'Serre sud',
  constructionDate: '2024-05-01T00:00:00+00:00',
  land,
  landAreas: [landArea],
  createdAt: '2026-03-12T08:30:00+00:00',
  updatedAt: null,
};
const landGreenhouse = {
  id: uuid,
  name: 'Serre sud',
  constructionDate: new Date('2024-05-01T00:00:00+00:00'),
  landId: land,
  landAreaIds: [landArea],
  createdAt: new Date('2026-03-12T08:30:00+00:00'),
  updatedAt: undefined,
};

describe('land greenhouses response', () => {
  it('maps each greenhouse of a page, its land and its areas as their ids', () => {
    expect(mapPage({ totalItems: 1, member: [item] }).member).toStrictEqual([landGreenhouse]);
  });

  it('holds no area when the API gives none', () => {
    expect(
      mapPage({ totalItems: 1, member: [{ ...item, landAreas: undefined }] }).member,
    ).toStrictEqual([{ ...landGreenhouse, landAreaIds: [] }]);
  });
});
