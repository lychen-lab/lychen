import { LAND_MEMBER_INVITATION_STATE } from '@lychen/typescript-front-model-business/land/LandMemberInvitation';
import { describe, expect, it } from 'vitest';
import { mapToModel as mapAccepted } from './accept-land-member-invitation/mapToModel';
import { mapToModel as mapEmailCheck } from './check-land-member-invitation-email/mapToModel';
import { mapToModel as mapCreated } from './create-land-member-invitation/mapToModel';
import { mapToRequest as toCreateRequest } from './create-land-member-invitation/mapToRequest';
import { mapToModel as mapPageByEmail } from './get-land-member-invitations-by-email/mapToModel';
import { mapToModel as mapPage } from './get-land-member-invitations/mapToModel';
import { mapToModel as mapRefused } from './refuse-land-member-invitation/mapToModel';
import { mapToModel as mapUpdated } from './update-land-member-invitation/mapToModel';
import { mapToRequest as toUpdateRequest } from './update-land-member-invitation/mapToRequest';

const uuid = '0190a1b2-0000-7000-8000-000000000001';
const land = '0190a1b2-0000-7000-8000-0000000000aa';
const role = '0190a1b2-0000-7000-8000-0000000000b1';
const item = {
  '@id': `/api/land_member_invitations/${uuid}`,
  '@type': 'LandMemberInvitation',
  uuid,
  email: 'ada@example.org',
  state: 'pending' as const,
  land,
  landName: 'Le Clos',
  landRoles: [role],
  landRoleNames: ['Jardinier'],
  acceptedAt: null,
  refusedAt: null,
  createdAt: '2026-03-12T08:30:00+00:00',
};
const invitation = {
  id: uuid,
  email: 'ada@example.org',
  state: LAND_MEMBER_INVITATION_STATE.Pending,
  land: { id: land, name: 'Le Clos' },
  landRoles: [{ id: role, name: 'Jardinier' }],
  acceptedAt: undefined,
  refusedAt: undefined,
  createdAt: new Date('2026-03-12T08:30:00+00:00'),
};

describe('land member invitation responses', () => {
  it.each([
    ['created', mapCreated],
    ['changed', mapUpdated],
    ['accepted', mapAccepted],
    ['refused', mapRefused],
  ])('a %s invitation is the front one, with its land and its roles', (_, mapToModel) => {
    expect(mapToModel(item)).toStrictEqual(invitation);
  });

  it.each([
    ["a land's", mapPage],
    ["an email's", mapPageByEmail],
  ])('maps each invitation of %s page', (_, mapToModel) => {
    expect(mapToModel({ totalItems: 1, member: [item] }).member).toStrictEqual([invitation]);
  });

  it('gives whether an email is free, and refuses an answer that does not say', () => {
    expect(mapEmailCheck({ isUnique: false })).toBe(false);
    expect(() => mapEmailCheck({})).toThrow('email unicity check result');
  });
});

describe('land member invitation requests', () => {
  it('sends the land, the email and the ids of the roles of a creation', () => {
    expect(
      toCreateRequest({ landId: land, email: 'ada@example.org', landRoleIds: [role] }),
    ).toStrictEqual({ body: { land, email: 'ada@example.org', landRoles: [role] } });
  });

  it('sends the ids of the roles an edit gives', () => {
    expect(toUpdateRequest({ id: uuid, input: { landRoleIds: [role] } })).toStrictEqual({
      path: { uuid },
      body: { landRoles: [role] },
    });
  });
});
