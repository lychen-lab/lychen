import { createZITADELAuth } from '@zitadel/vue';
import type { OidcAuth } from 'vue-oidc-client/vue3';
import type { RouteMeta, Router } from 'vue-router';

import { readRoles } from './roles';

/** The app's Zitadel application, from the app's environment (`VITE_ZITADEL_*`). */
export interface ZitadelConfig {
  /** The Zitadel instance's URL, the OIDC issuer: `VITE_ZITADEL_ISSUER`. */
  issuer: string;
  /** The client id of the app's Zitadel application (PKCE, user agent): `VITE_ZITADEL_CLIENT_ID`. */
  clientId: string;
  /**
   * The resource id of the Zitadel project holding that application, which puts the project in
   * the token's audience and its roles in the user's profile: `VITE_ZITADEL_PROJECT_RESOURCE_ID`.
   */
  projectResourceId?: string;
}

export interface ZitadelAuth {
  /** vue-oidc-client's sign-in: the user (`isAuthenticated`, `userProfile`), `signIn`, `signOut`. */
  readonly oidcAuth: OidcAuth;
  /**
   * The `meta` of a route that needs a signed-in user: an anonymous visitor is sent to Zitadel's
   * sign-in, then back to the route.
   */
  readonly protectedRouteMeta: RouteMeta;
  /**
   * The signed-in user's access token, or undefined when nobody is signed in: the bearer token
   * the app gives the API libs (`configureApiClients({ bearerToken: auth.getAccessToken })`).
   */
  readonly getAccessToken: () => string | undefined;
  /**
   * Whether the signed-in user holds this Zitadel role, by its key (`ROLE_ESPACE_MODERATOR`).
   * False when nobody is signed in. Reactive: read in a `computed`, it follows the sign-in, the
   * sign-out and the renewals of the token.
   *
   * It only decides what the front shows: the API checks the role again on every request.
   * Outside a component (a route guard), read it only after `startup`, or a user still loading
   * from storage reads as signed out.
   */
  hasRole(role: string): boolean;
  /**
   * Guards the routes of `protectedRouteMeta`, handles Zitadel's sign-in callback on the router
   * and restores the session: the app awaits it before it uses the router.
   */
  startup(router: Router): Promise<void>;
}

/**
 * The app's Zitadel sign-in, created by its main.ts: nothing happens when this module is
 * imported, so a library or a test can import it without a browser or a Zitadel.
 *
 * No listener of our own on `oidcAuth.events`: vue-oidc-client already handles them (a failed
 * silent renew is retried, or sends to sign-in; an expired token or a sign-out clears the user),
 * and oidc-client reports its own errors. Never log the user: it holds the access, ID and
 * refresh tokens.
 */
export function createZitadelAuth({
  issuer,
  clientId,
  projectResourceId,
}: ZitadelConfig): ZitadelAuth {
  const { oidcAuth } = createZITADELAuth({
    issuer,
    client_id: clientId,
    project_resource_id: projectResourceId,
  });

  return {
    oidcAuth,
    protectedRouteMeta: { authName: oidcAuth.authName },
    getAccessToken: () => (oidcAuth.isAuthenticated ? oidcAuth.accessToken : undefined),
    hasRole: (role) =>
      oidcAuth.isAuthenticated && readRoles(oidcAuth.userProfile, projectResourceId).includes(role),
    async startup(router) {
      oidcAuth.useRouter(router);
      await oidcAuth.startup();
    },
  };
}
