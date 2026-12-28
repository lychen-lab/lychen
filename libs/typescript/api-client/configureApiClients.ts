import type { BearerTokenProvider } from './bearerToken';

let appBearerToken: BearerTokenProvider | undefined;

export interface ApiClientsConfiguration {
  /** Gives the signed-in user's token, which every API front lib's client sends. */
  bearerToken?: BearerTokenProvider;
}

/**
 * What the app gives the clients of every API front lib (libs/vue/business/<api>/api), once, in its
 * main.ts before it mounts:
 *
 *   configureApiClients({ bearerToken: auth.getAccessToken });
 *
 * The libs know no identity provider: they send the token of the provider the app gave.
 */
export function configureApiClients({ bearerToken }: ApiClientsConfiguration): void {
  appBearerToken = bearerToken;
}

/**
 * The token of the provider the app gave configureApiClients, read at each request: undefined
 * before the app gave one, without one, or while nobody is signed in. Every API front lib passes
 * it as its client's `bearerToken`.
 */
export function configuredBearerToken(): ReturnType<BearerTokenProvider> {
  return appBearerToken?.();
}
