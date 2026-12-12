import { LAND_MEMBER_PERMISSION } from '@lychen/typescript-front-model-business/land/LandMemberPermission';
import { describe, expect, it } from 'vitest';
import { mapToModel as mapPage } from './get-land-members/mapToModel';
import { mapToModel as mapMine } from './get-my-land-member/mapToModel';
import { mapToModel as mapUpdated } from './update-land-member/mapToModel';
import { mapToRequest } from './update-land-member/mapToRequest';

const uuid = '0190a1b2-0000-7000-8000-000000000001';
const land = '0190a1b2-0000-7000-8000-0000000000aa';
const roles = ['0190a1b2-0000-7000-8000-0000000000b1', '0190a1b2-0000-7000-8000-0000000000b2'];
const item = {
  '@id': `/api/land_members/${uuid}`,
  '@type': 'LandMember',
  uuid,
  personGivenName: 'Ada',
  personFamilyName: null,
  joinedAt: '2026-03-12T08:30:00+00:00',
  owner: false,
  land,
  landRoles: roles,
  landRoleNames: ['Jardinier', 'Trésorier'],
  permissions: ['land_member:land:patch' as const],
};
const landMember = {
  id: uuid,
  person: { firstName: 'Ada', lastName: undefined },
  joinedAt: new Date('2026-03-12T08:30:00+00:00'),
  owner: false,
  landId: land,
  landRoles: [
    { id: roles[0], name: 'Jardinier' },
    { id: roles[1], name: 'Trésorier' },
  ],
  permissions: [LAND_MEMBER_PERMISSION.LandPatch],
};

describe('land member responses', () => {
  it.each([
    ["user's own", mapMine],
    ['changed', mapUpdated],
  ])('the %s membership is the front one, each role with its name', (_, mapToModel) => {
    expect(mapToModel(item)).toStrictEqual(landMember);
  });

  it('maps each member of a page', () => {
    expect(mapPage({ totalItems: 1, member: [item] }).member).toStrictEqual([landMember]);
  });

  it('a member the API says nothing more of owns nothing and may do nothing', () => {
    const { '@id': id, '@type': type } = item;

    expect(mapMine({ '@id': id, '@type': type, uuid })).toMatchObject({
      owner: false,
      permissions: [],
      landRoles: [],
    });
  });
});

describe('land member requests', () => {
  it('sends the ids of the roles the member holds from now on', () => {
    expect(mapToRequest({ id: uuid, input: { landRoleIds: [roles[0]!] } })).toStrictEqual({
      path: { uuid },
      body: { landRoles: [roles[0]] },
    });
  });
});
