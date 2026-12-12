import { EspaceApi } from '@lychen/typescript-espace-api-sdk/generated/espace-api';
import { createClient } from '@lychen/typescript-espace-api-sdk/generated/espace-api/client';
import { afterEach, describe, expect, it } from 'vitest';
import { configureApiClients, configuredBearerToken } from './configureApiClients';
import { createApiClient } from './createApiClient';

// A real generated client (the espace SDK's), created at import time as an API front lib's is,
// before the app configures anything.
const requests: Request[] = [];
const api = new EspaceApi({
  client: createApiClient(createClient, {
    baseUrl: 'https://api.example.org',
    bearerToken: configuredBearerToken,
    config: {
      fetch: async (input: RequestInfo | URL) => {
        requests.push(input as Request);
        return new Response('{}', { headers: { 'Content-Type': 'application/ld+json' } });
      },
    },
  }),
});

async function authorizationSent(): Promise<string | null> {
  await api.apiAreaProposalsUuidGet({ path: { uuid: 'p1' } });
  return requests.at(-1)?.headers.get('Authorization') ?? null;
}

describe('configureApiClients', () => {
  afterEach(() => {
    configureApiClients({});
  });

  it('sends no token before the app gives a provider', async () => {
    expect(configuredBearerToken()).toBeUndefined();
    expect(await authorizationSent()).toBeNull();
  });

  it('sends the token of the provider the app gives, from then on', async () => {
    let token: string | undefined = 'token-1';
    configureApiClients({ bearerToken: () => token });

    expect(await authorizationSent()).toBe('Bearer token-1');

    token = undefined;
    expect(await authorizationSent()).toBeNull();
  });
});
