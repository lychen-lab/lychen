import { EspaceApi } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { createClient } from '@lychen/typescript-espace-api-sdk/generated/espace-api/client';
import { createApiClient } from '@lychen/typescript-api-client/createApiClient';
import { configuredBearerToken } from '@lychen/typescript-api-client/configureApiClients';

// Set up like every API's client (libs/typescript/api-client), with the token the app gives
// (configureApiClients, in its main.ts): pass `interceptors` to change espace's own.
const api = new EspaceApi({
  client: createApiClient(createClient, {
    baseUrl: import.meta.env.VITE_ESPACE_API_URL,
    bearerToken: configuredBearerToken,
  }),
});

// The public reads (`/api/public/`) send no token: the public site has none, and a token would
// keep a shared cache from serving the answer to anyone else (`Vary: Authorization`).
const publicApi = new EspaceApi({
  client: createApiClient(createClient, { baseUrl: import.meta.env.VITE_ESPACE_API_URL }),
});

/**
 * The espace-api SDK, for this lib's endpoint composables only: the front calls those,
 * which speak its models, never the SDK and the API's representations directly.
 */
export function useEspaceApi() {
  return { api };
}

/** The same SDK without a token, for the public reads of this lib's endpoint composables only. */
export function usePublicEspaceApi() {
  return { api: publicApi };
}
