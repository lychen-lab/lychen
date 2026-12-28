import { createMemoryHistory, createRouter } from 'vue-router';
import { afterEach, describe, expect, it, vi } from 'vitest';
import { computed } from 'vue';

import { createZitadelAuth } from './createZitadelAuth';

const { oidcAuth, createZITADELAuth } = await vi.hoisted(async () => {
  const { reactive } = await import('vue');
  // Reactive, as vue-oidc-client's is.
  const oidcAuth = reactive({
    authName: 'zitadel',
    isAuthenticated: false,
    accessToken: 'access-token',
    userProfile: {} as Record<string, unknown>,
    useRouter: vi.fn(),
    startup: vi.fn(async () => true),
  });
  return { oidcAuth, createZITADELAuth: vi.fn(() => ({ oidcAuth, hasRole: vi.fn() })) };
});

// Zitadel itself is not under test, and its client needs a browser.
vi.mock('@zitadel/vue', () => ({ createZITADELAuth }));

const CONFIG = {
  issuer: 'https://zitadel.example',
  clientId: 'client-1',
  projectResourceId: 'project-1',
};

describe('createZitadelAuth', () => {
  afterEach(() => {
    oidcAuth.isAuthenticated = false;
    oidcAuth.userProfile = {};
    vi.clearAllMocks();
  });

  it('creates no Zitadel client until the app asks for one', () => {
    expect(createZITADELAuth).not.toHaveBeenCalled();

    createZitadelAuth(CONFIG);

    expect(createZITADELAuth).toHaveBeenCalledWith({
      issuer: 'https://zitadel.example',
      client_id: 'client-1',
      project_resource_id: 'project-1',
    });
  });

  it('gives the access token only while a user is signed in', () => {
    const auth = createZitadelAuth(CONFIG);
    expect(auth.getAccessToken()).toBeUndefined();

    oidcAuth.isAuthenticated = true;

    expect(auth.getAccessToken()).toBe('access-token');
  });

  it("knows the signed-in user's roles, from the claims of the app's Zitadel project", () => {
    const auth = createZitadelAuth(CONFIG);
    oidcAuth.isAuthenticated = true;
    oidcAuth.userProfile = {
      'urn:zitadel:iam:org:project:roles': { ROLE_A: { '311': 'lychen.localhost' } },
      'urn:zitadel:iam:org:project:project-1:roles': { ROLE_B: { '311': 'lychen.localhost' } },
      'urn:zitadel:iam:org:project:project-2:roles': { ROLE_C: { '311': 'lychen.localhost' } },
    };

    expect(auth.hasRole('ROLE_A')).toBe(true);
    expect(auth.hasRole('ROLE_B')).toBe(true);
    expect(auth.hasRole('ROLE_C')).toBe(false);
  });

  it('follows the sign-in and the sign-out when a role is read in a computed', () => {
    const auth = createZitadelAuth(CONFIG);
    const isModerator = computed(() => auth.hasRole('ROLE_MODERATOR'));
    expect(isModerator.value).toBe(false);

    oidcAuth.userProfile = {
      'urn:zitadel:iam:org:project:roles': { ROLE_MODERATOR: { '311': 'lychen.localhost' } },
    };
    expect(isModerator.value).toBe(false);

    oidcAuth.isAuthenticated = true;
    expect(isModerator.value).toBe(true);

    oidcAuth.isAuthenticated = false;
    expect(isModerator.value).toBe(false);
  });

  it('guards the routes of protectedRouteMeta on the router, then restores the session', async () => {
    const auth = createZitadelAuth(CONFIG);
    const router = createRouter({ history: createMemoryHistory(), routes: [] });

    await auth.startup(router);

    expect(auth.protectedRouteMeta).toEqual({ authName: 'zitadel' });
    expect(oidcAuth.useRouter).toHaveBeenCalledWith(router);
    expect(oidcAuth.startup).toHaveBeenCalledOnce();
  });
});
