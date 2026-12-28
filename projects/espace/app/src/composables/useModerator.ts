import { computed } from 'vue';
import type { NavigationGuard } from 'vue-router';
import type { ZitadelAuth } from '@lychen/vue-zitadel/createZitadelAuth';
import { useZitadelAuth } from '@lychen/vue-zitadel/useZitadelAuth';

/**
 * The key of the Zitadel role of espace's moderators: espace-api's App\Security\Role::MODERATOR.
 * The front only uses it to show or hide the moderation screens: the API checks it on every
 * request, and answers 404 to anyone else.
 */
export const MODERATOR_ROLE = 'ROLE_ESPACE_MODERATOR';

/** Whether the signed-in user moderates the listings; follows the sign-in and sign-out. */
export function useIsModerator() {
  const auth = useZitadelAuth();
  return computed(() => auth.hasRole(MODERATOR_ROLE));
}

/**
 * Lets moderators in, and sends anyone else to `redirect`. The user is already known when it
 * runs, on a page opened at a moderation URL too: main.ts awaits `auth.startup()`, which loads
 * them from storage, before it installs the router, and the guard of `auth.protectedRouteMeta`
 * runs first and sends an anonymous visitor to sign in.
 */
export function requireModerator(auth: ZitadelAuth, redirect: string): NavigationGuard {
  return () => (auth.hasRole(MODERATOR_ROLE) ? true : { name: redirect, replace: true });
}
