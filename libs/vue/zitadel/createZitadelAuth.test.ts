import { createMemoryHistory, createRouter } from 'vue-router';
import { afterEach, describe, expect, it, vi } from 'vitest';

import { createZitadelAuth } from './createZitadelAuth';

const { oidcAuth, createZITADELAuth } = vi.hoisted(() => {
  const oidcAuth = {
    authName: 'zitadel',
    isAuthenticated: false,
    accessToken: 'access-token',
    useRouter: vi.fn(),
    startup: vi.fn(async () => true),
  };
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

  it('guards the routes of protectedRouteMeta on the router, then restores the session', async () => {
    const auth = createZitadelAuth(CONFIG);
    const router = createRouter({ history: createMemoryHistory(), routes: [] });

    await auth.startup(router);

    expect(auth.protectedRouteMeta).toEqual({ authName: 'zitadel' });
    expect(oidcAuth.useRouter).toHaveBeenCalledWith(router);
    expect(oidcAuth.startup).toHaveBeenCalledOnce();
  });
});
