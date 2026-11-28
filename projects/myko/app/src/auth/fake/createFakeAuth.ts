import { computed, ref } from 'vue';
import type { Router } from 'vue-router';

import { ROUTE_NAME } from '@/router/routeNames';

import type { Auth } from '../Auth';
import { SIGN_IN_SCREEN_ROUTE_META, installSignInScreenGuard } from '../signInGuard';

const STORAGE_KEY = 'myko-fake-auth-user';
const FAKE_USER_NAME = 'Dev Myko';

/**
 * Local development only, without any Zitadel: "signing in" stores a fake user in the browser.
 * createAuth imports it behind import.meta.env.DEV, so a production build never contains it.
 * It sends no token: an API that checks one rejects these requests, as it should.
 */
export function createFakeAuth(): Auth {
  const user = ref<string | undefined>(readUser());
  const isAuthenticated = computed(() => user.value !== undefined);
  let appRouter: Router | undefined;

  return {
    isConfigured: true,
    isAuthenticated,
    protectedRouteMeta: SIGN_IN_SCREEN_ROUTE_META,
    userName: computed(() => user.value),
    getAccessToken: () => undefined,
    async signIn() {
      user.value = FAKE_USER_NAME;
      writeUser(user.value);
    },
    // Zitadel leaves the app to sign out; the fake login stays in it, so it goes to the sign-in
    // screen itself instead of leaving a signed-out visitor on the screen they were on.
    async signOut() {
      user.value = undefined;
      writeUser(undefined);
      await appRouter?.push({ name: ROUTE_NAME.SignIn });
    },
    async startup(router) {
      appRouter = router;
      installSignInScreenGuard(router, () => isAuthenticated.value);
    },
  };
}

function readUser(): string | undefined {
  try {
    return localStorage.getItem(STORAGE_KEY) ?? undefined;
  } catch {
    return undefined;
  }
}

function writeUser(name: string | undefined): void {
  try {
    if (name === undefined) {
      localStorage.removeItem(STORAGE_KEY);
    } else {
      localStorage.setItem(STORAGE_KEY, name);
    }
  } catch {
    // Storage unavailable (private mode): the fake session lasts until the page reloads.
  }
}
