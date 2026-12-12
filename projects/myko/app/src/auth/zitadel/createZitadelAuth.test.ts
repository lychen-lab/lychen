import { createMemoryHistory, createRouter } from 'vue-router';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';

import { ROUTE_NAME } from '@/router/routeNames';

const zitadel = {
  oidcAuth: { isAuthenticated: false, userProfile: {}, signIn: vi.fn(), signOut: vi.fn() },
  protectedRouteMeta: { authName: 'zitadel-test' },
  getAccessToken: () => undefined,
  startup: vi.fn(async () => {}),
};

const createZitadel = vi.fn(() => zitadel);

// Zitadel itself is not under test, and its client needs a browser.
vi.mock('@lychen/vue-zitadel/createZitadelAuth', () => ({ createZitadelAuth: createZitadel }));

async function load() {
  const { createZitadelAuth } = await import('./createZitadelAuth');
  return createZitadelAuth();
}

describe('createZitadelAuth', () => {
  beforeEach(() => {
    vi.stubEnv('VITE_ZITADEL_ISSUER', 'https://zitadel.example');
    vi.stubEnv('VITE_ZITADEL_CLIENT_ID', 'client-1');
  });

  afterEach(() => {
    vi.unstubAllEnvs();
    vi.clearAllMocks();
  });

  describe('configured', () => {
    it('leaves the protection to the identity provider, as Espace does', async () => {
      const auth = await load();
      const router = createRouter({ history: createMemoryHistory(), routes: [] });

      await auth.startup(router);

      expect(auth.isConfigured).toBe(true);
      expect(createZitadel).toHaveBeenCalledWith(
        expect.objectContaining({ issuer: 'https://zitadel.example', clientId: 'client-1' }),
      );
      expect(auth.protectedRouteMeta).toEqual({ authName: 'zitadel-test' });
      expect(zitadel.startup).toHaveBeenCalledWith(router);
    });
  });

  describe.each([
    ['no issuer', '', 'client-1'],
    ['no client id', 'https://zitadel.example', ''],
    ['the placeholders config.js keeps', '${ZITADEL_ISSUER}', '${ZITADEL_CLIENT_ID}'],
    ['an issuer left as a placeholder', '${ZITADEL_ISSUER}', 'client-1'],
    ['a client id left as a placeholder', 'https://zitadel.example', '${ZITADEL_CLIENT_ID}'],
    ['an issuer that is not an http(s) address', 'zitadel.example', 'client-1'],
  ])('not configured: %s', (_what, issuer, clientId) => {
    beforeEach(() => {
      vi.stubEnv('VITE_ZITADEL_ISSUER', issuer);
      vi.stubEnv('VITE_ZITADEL_CLIENT_ID', clientId);
    });

    it('never creates the identity provider, and asks for the sign-in screen instead', async () => {
      const Empty = { render: () => null };
      const auth = await load();
      const router = createRouter({
        history: createMemoryHistory(),
        routes: [
          { path: '/', component: Empty, meta: auth.protectedRouteMeta, name: ROUTE_NAME.Home },
          { path: '/sign-in', component: Empty, name: ROUTE_NAME.SignIn },
        ],
      });

      await auth.startup(router);
      await router.push('/');

      expect(auth.isConfigured).toBe(false);
      expect(createZitadel).not.toHaveBeenCalled();
      expect(auth.getAccessToken()).toBeUndefined();
      expect(router.currentRoute.value.name).toBe(ROUTE_NAME.SignIn);
    });
  });
});
