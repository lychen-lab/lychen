import { computed } from 'vue';

import zitadelAuth from '@lychen/vue-zitadel/ZitadelAuth';
import { getAccessToken } from '@lychen/vue-zitadel/getAccessToken';

import type { Auth } from '../Auth';
import { SIGN_IN_SCREEN_ROUTE_META, installSignInScreenGuard } from '../signInGuard';

export function createZitadelAuth(): Auth {
  const { oidcAuth } = zitadelAuth;

  const isConfigured = isZitadelConfigured(
    import.meta.env.VITE_ZITADEL_ISSUER,
    import.meta.env.VITE_ZITADEL_CLIENT_ID,
  );

  return {
    isConfigured,
    // Configured: the identity provider's own guard (`meta.authName`, as in Espace) sends an
    // anonymous visitor to Zitadel and brings them back. Not configured, there is no Zitadel to
    // go to: the sign-in screen says so.
    protectedRouteMeta: isConfigured ? { authName: oidcAuth.authName } : SIGN_IN_SCREEN_ROUTE_META,
    isAuthenticated: computed(() => oidcAuth.isAuthenticated),
    userName: computed(() =>
      oidcAuth.isAuthenticated
        ? (oidcAuth.userProfile.name ?? oidcAuth.userProfile.preferred_username)
        : undefined,
    ),
    getAccessToken,
    async signIn() {
      await oidcAuth.signIn();
    },
    async signOut() {
      await oidcAuth.signOut();
    },
    async startup(router) {
      oidcAuth.useRouter(router);
      if (isConfigured) {
        await oidcAuth.startup();
      } else {
        installSignInScreenGuard(router, () => false);
      }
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
