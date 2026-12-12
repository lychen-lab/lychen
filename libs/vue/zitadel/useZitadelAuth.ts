import { inject, type InjectionKey } from 'vue';

import type { ZitadelAuth } from './createZitadelAuth';

/** The app's Zitadel sign-in, which its main.ts provides: `app.provide(ZITADEL_AUTH_KEY, auth)`. */
export const ZITADEL_AUTH_KEY: InjectionKey<ZitadelAuth> = Symbol('zitadel-auth');

/** The app's Zitadel sign-in, in a component: the signed-in user's profile, signIn, signOut. */
export function useZitadelAuth(): ZitadelAuth {
  const auth = inject(ZITADEL_AUTH_KEY);
  if (!auth) {
    throw new Error(
      'useZitadelAuth() needs the auth provided by main.ts (app.provide(ZITADEL_AUTH_KEY, …))',
    );
  }
  return auth;
}
