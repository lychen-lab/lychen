import zitadelAuth from './ZitadelAuth';
import { readRoles } from './roles';

/**
 * Whether the signed-in user holds this Zitadel role, by its key (`ROLE_ESPACE_MODERATOR`).
 * False when nobody is signed in. Reactive: read in a `computed`, it follows the sign-in, the
 * sign-out and the renewals of the token.
 *
 * It only decides what the front shows: the API checks the role again on every request.
 * Wait for `zitadelAuth.oidcAuth.startup()` before reading it outside a component (a route
 * guard), or a user still loading from storage reads as signed out.
 */
export function hasRole(role: string): boolean {
  const { isAuthenticated, userProfile } = zitadelAuth.oidcAuth;

  return (
    isAuthenticated &&
    readRoles(userProfile, import.meta.env.VITE_ZITADEL_PROJECT_RESOURCE_ID).includes(role)
  );
}
