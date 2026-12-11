import { computed } from 'vue';
import type { NavigationGuard } from 'vue-router';
import zitadelAuth from '@lychen/vue-zitadel/ZitadelAuth';
import { hasRole } from '@lychen/vue-zitadel/hasRole';

/**
 * The key of the Zitadel role of espace's moderators: espace-api's App\Security\Role::MODERATOR.
 * The front only uses it to show or hide the moderation screens: the API checks it on every
 * request, and answers 404 to anyone else.
 */
export const MODERATOR_ROLE = 'ROLE_ESPACE_MODERATOR';

/** Whether the signed-in user moderates the listings; follows the sign-in and sign-out. */
export function useIsModerator() {
  return computed(() => hasRole(MODERATOR_ROLE));
}

/**
 * Lets moderators in, and sends anyone else to `redirect`. It waits for the user to be loaded
 * from storage first: on a page opened at a moderation URL, they are not yet.
 */
export function requireModerator(redirect: string): NavigationGuard {
  return async () => {
    await zitadelAuth.oidcAuth.startup();
    return hasRole(MODERATOR_ROLE) ? true : { name: redirect, replace: true };
  };
}
