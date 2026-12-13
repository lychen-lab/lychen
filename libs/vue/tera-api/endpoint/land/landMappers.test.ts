import { describe, expect, it } from 'vitest';
import { mapToModel as mapCreated } from './create-land/mapToModel';
import { mapToRequest as toCreateRequest } from './create-land/mapToRequest';
import { mapToModel as mapOne } from './get-land/mapToModel';
import { mapToModel as mapPage } from './get-lands/mapToModel';
import { mapToModel as mapUpdated } from './update-land/mapToModel';
import { mapToRequest as toUpdateRequest } from './update-land/mapToRequest';

const uuid = '0190a1b2-0000-7000-8000-000000000001';
const member = '0190a1b2-0000-7000-8000-0000000000bb';
const area = '0190a1b2-0000-7000-8000-0000000000cc';
// A land as the API gives it when it leaves out its members and areas.
const bareItem = {
  '@id': `/api/lands/${uuid}`,
  '@type': 'Land',
  uuid,
  name: 'Verger des Coteaux',
  surface: 1200,
  altitude: null,
  createdAt: '2026-03-12T08:30:00+00:00',
  updatedAt: '2026-03-13T09:00:00+00:00',
};
const item = { ...bareItem, landMembers: [member], landAreas: [area] };
const land = {
  id: uuid,
  name: 'Verger des Coteaux',
  surface: 1200,
  altitude: undefined,
  createdAt: new Date('2026-03-12T08:30:00+00:00'),
  updatedAt: new Date('2026-03-13T09:00:00+00:00'),
};

describe('land responses', () => {
  it.each([
    ['read', mapOne],
    ['created', mapCreated],
    ['changed', mapUpdated],
  ])('a %s land is the front land, identified by its uuid, with no null', (_, mapToModel) => {
    expect(mapToModel(item)).toStrictEqual(land);
  });

  it('maps each land of a page, with its members and areas, and keeps its total', () => {
    const page = mapPage({ totalItems: 12, member: [item] });

    expect(page.totalItems).toBe(12);
    expect(page.member).toStrictEqual([{ ...land, landMemberIds: [member], landAreaIds: [area] }]);
  });

  it('gives empty lists for the members and areas the API leaves out', () => {
    expect(mapPage({ totalItems: 1, member: [bareItem] }).member).toStrictEqual([
      { ...land, landMemberIds: [], landAreaIds: [] },
    ]);
  });

  it('refuses a land the API gave without its uuid', () => {
    expect(() => mapOne({ ...item, uuid: null })).toThrow('land uuid');
  });
});

describe('land requests', () => {
  it('sends what a creation gives, an altitude of 0 included', () => {
    expect(toCreateRequest({ name: 'Verger', surface: 120, altitude: 0 })).toStrictEqual({
      body: { name: 'Verger', surface: 120, altitude: 0 },
    });
  });

  it('sends only what an edit changes', () => {
    expect(toUpdateRequest({ id: uuid, input: { name: 'Grand verger' } })).toStrictEqual({
      path: { uuid },
      body: { name: 'Grand verger' },
    });
  });
});
