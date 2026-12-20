import { describe, expect, it } from 'vitest';
import { readRoles } from './roles';

const ORG = { '311': 'lychen.localhost' };

describe('roles of a Zitadel user profile', () => {
  it('reads the role keys of the project roles claim', () => {
    expect(
      readRoles({
        sub: '42',
        'urn:zitadel:iam:org:project:roles': { ROLE_ESPACE_MODERATOR: ORG, ROLE_OTHER: ORG },
      }),
    ).toEqual(['ROLE_ESPACE_MODERATOR', 'ROLE_OTHER']);
  });

  it('reads the claim that names the project too, each key once', () => {
    expect(
      readRoles(
        {
          'urn:zitadel:iam:org:project:roles': { ROLE_ESPACE_MODERATOR: ORG },
          'urn:zitadel:iam:org:project:123:roles': { ROLE_ESPACE_MODERATOR: ORG, ROLE_B: ORG },
          'urn:zitadel:iam:org:project:999:roles': { ROLE_OF_ANOTHER_PROJECT: ORG },
        },
        '123',
      ),
    ).toEqual(['ROLE_ESPACE_MODERATOR', 'ROLE_B']);
  });

  it('reads a list of role objects as well', () => {
    expect(
      readRoles({
        'urn:zitadel:iam:org:project:roles': [{ ROLE_ESPACE_MODERATOR: ORG }, { ROLE_B: ORG }],
      }),
    ).toEqual(['ROLE_ESPACE_MODERATOR', 'ROLE_B']);
  });

  it('gives no role when the claims are missing or malformed', () => {
    expect(readRoles({ sub: '42' })).toEqual([]);
    expect(readRoles({ 'urn:zitadel:iam:org:project:roles': 'ROLE_ESPACE_MODERATOR' })).toEqual([]);
    expect(readRoles({ 'urn:zitadel:iam:org:project:roles': ['ROLE_ESPACE_MODERATOR'] })).toEqual(
      [],
    );
    expect(readRoles({ 'urn:zitadel:iam:org:project:roles': null })).toEqual([]);
  });
});
