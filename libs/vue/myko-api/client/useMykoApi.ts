import { MykoApi } from '@lychen/typescript-myko-api-sdk/generated/myko-api';
import { createClient } from '@lychen/typescript-myko-api-sdk/generated/myko-api/client';
import { createApiClient } from '@lychen/typescript-api-client/createApiClient';
import { getAccessToken } from '@lychen/vue-zitadel/getAccessToken';

// Set up like every API's client (libs/typescript/api-client), with the signed-in
// user's token: pass `interceptors` to change myko's own.
const api = new MykoApi({
  client: createApiClient(createClient, {
    baseUrl: import.meta.env.VITE_MYKO_API_HOST,
    bearerToken: getAccessToken,
  }),
});

/**
 * The myko-api SDK, for this lib's endpoint composables only: the front calls those,
 * which speak its models, never the SDK and the API's representations directly.
 */
export function useMykoApi() {
  return { api };
}
