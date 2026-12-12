import { computed } from 'vue';

import { createZitadelAuth as createZitadel } from '@lychen/vue-zitadel/createZitadelAuth';

import type { Auth } from '../Auth';
import { SIGN_IN_SCREEN_ROUTE_META, installSignInScreenGuard } from '../signInGuard';

export function createZitadelAuth(): Auth {
  const issuer = import.meta.env.VITE_ZITADEL_ISSUER;
  const clientId = import.meta.env.VITE_ZITADEL_CLIENT_ID;
  if (!isZitadelConfigured(issuer, clientId)) {
    return createUnconfiguredAuth();
  }

  const zitadel = createZitadel({
    issuer,
    clientId,
    projectResourceId: import.meta.env.VITE_ZITADEL_PROJECT_RESOURCE_ID,
  });
  const { oidcAuth } = zitadel;

  return {
    isConfigured: true,
    // The identity provider's own guard (`meta.authName`, as in Espace) sends an anonymous
    // visitor to Zitadel and brings them back.
    protectedRouteMeta: zitadel.protectedRouteMeta,
    isAuthenticated: computed(() => oidcAuth.isAuthenticated),
    userName: computed(() =>
      oidcAuth.isAuthenticated
        ? (oidcAuth.userProfile.name ?? oidcAuth.userProfile.preferred_username)
        : undefined,
    ),
    getAccessToken: zitadel.getAccessToken,
    async signIn() {
      await oidcAuth.signIn();
    },
    async signOut() {
      await oidcAuth.signOut();
    },
    async startup(router) {
      await zitadel.startup(router);
    },
  };
}

/**
 * No Zitadel to go to, so no Zitadel client either: nobody signs in, and the sign-in screen
 * says that sign-in is not configured (it offers no sign-in button, `isConfigured`).
 */
function createUnconfiguredAuth(): Auth {
  return {
    isConfigured: false,
    protectedRouteMeta: SIGN_IN_SCREEN_ROUTE_META,
    isAuthenticated: computed(() => false),
    userName: computed(() => undefined),
    getAccessToken: () => undefined,
    async signIn() {
      throw new Error(
        'Zitadel is not configured: set VITE_ZITADEL_ISSUER and VITE_ZITADEL_CLIENT_ID.',
      );
    },
    async signOut() {
      // Nobody is signed in.
    },
    async startup(router) {
      installSignInScreenGuard(router, () => false);
    },
  };
}

/**
 * Zitadel is configured when its issuer is an http(s) address and its client id is set. The
 * `${ZITADEL_ISSUER}` and `${ZITADEL_CLIENT_ID}` that `config.js` keeps when the container has no
 * such variables are not values: without them, the sign-in screen says that sign-in is not
 * configured, instead of a blank page.
 */
function isZitadelConfigured(issuer: string | undefined, clientId: string | undefined): boolean {
  const client = clientId?.trim();
  if (!client || client.includes('${')) {
    return false;
  }

  try {
    const { protocol } = new URL(issuer?.trim() ?? '');
    return protocol === 'http:' || protocol === 'https:';
  } catch {
    return false;
  }
}
