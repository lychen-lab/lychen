import { LAND_MEMBER_PERMISSION } from '@lychen/typescript-front-model-business/land/LandMemberPermission';
import { describe, expect, it } from 'vitest';
import { mapToModel as mapCreated } from './create-land-role/mapToModel';
import { mapToRequest as toCreateRequest } from './create-land-role/mapToRequest';
import { mapToModel as mapPage } from './get-land-roles/mapToModel';
import { mapToModel as mapUpdated } from './update-land-role/mapToModel';
import { mapToRequest as toUpdateRequest } from './update-land-role/mapToRequest';

const uuid = '0190a1b2-0000-7000-8000-000000000001';
const land = '0190a1b2-0000-7000-8000-0000000000aa';
const item = {
  '@id': `/api/land_roles/${uuid}`,
  '@type': 'LandRole',
  uuid,
  name: 'Jardinier',
  permissions: ['land_member:land:patch' as const],
  position: 0,
  land,
  createdAt: '2026-03-12T08:30:00+00:00',
  updatedAt: null,
};
// What an API newer than the front gives.
const withUnknown = ['land_member:land:paint', ...item.permissions] as typeof item.permissions;
const landRole = {
  id: uuid,
  name: 'Jardinier',
  permissions: [LAND_MEMBER_PERMISSION.LandPatch],
  position: 0,
  landId: land,
  landMemberIds: [],
  createdAt: new Date('2026-03-12T08:30:00+00:00'),
  updatedAt: undefined,
};

describe('land role responses', () => {
  it.each([
    ['created', mapCreated],
    ['changed', mapUpdated],
  ])('a %s role is the front role, identified by its uuid, with no null', (_, mapToModel) => {
    expect(mapToModel(item)).toStrictEqual(landRole);
  });

  it('maps each role of a page', () => {
    expect(mapPage({ totalItems: 1, member: [item] }).member).toStrictEqual([
      { ...landRole, unknownPermissions: [] },
    ]);
  });

  it('leaves out a permission the front does not know yet', () => {
    expect(mapCreated({ ...item, permissions: withUnknown }).permissions).toStrictEqual([
      LAND_MEMBER_PERMISSION.LandPatch,
    ]);
  });

  it('keeps apart, in a page, the permissions the front does not know yet', () => {
    const [role] = mapPage({
      totalItems: 1,
      member: [{ ...item, permissions: withUnknown }],
    }).member;

    expect(role?.permissions).toStrictEqual([LAND_MEMBER_PERMISSION.LandPatch]);
    expect(role?.unknownPermissions).toStrictEqual(['land_member:land:paint']);
  });
});

describe('land role requests', () => {
  it('sends the land with what a creation gives', () => {
    expect(
      toCreateRequest({ landId: land, name: 'Jardinier', permissions: item.permissions }),
    ).toStrictEqual({ body: { land, name: 'Jardinier', permissions: item.permissions } });
  });

  it('sends only what an edit changes', () => {
    expect(toUpdateRequest({ id: uuid, input: { name: 'Jardinière' } })).toStrictEqual({
      path: { uuid },
      body: { name: 'Jardinière' },
    });
  });

  it('keeps the permissions the front does not know when an edit changes the others', () => {
    const input = {
      permissions: [LAND_MEMBER_PERMISSION.LandPatch, LAND_MEMBER_PERMISSION.LandDelete],
      unknownPermissions: ['land_member:land:paint'],
    };

    expect(toUpdateRequest({ id: uuid, input }).body).toStrictEqual({
      permissions: ['land_member:land:patch', 'land_member:land:delete', 'land_member:land:paint'],
    });
  });

  it('sends no permission when an edit changes none, unknown ones included', () => {
    const input = { name: 'Jardinière', unknownPermissions: ['land_member:land:paint'] };

    expect(toUpdateRequest({ id: uuid, input }).body).toStrictEqual({ name: 'Jardinière' });
  });
});
