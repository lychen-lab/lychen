---
name: api-sdks
description: How the APIs' TypeScript and PHP SDKs are built and used. Use when generating, regenerating or scaffolding an API's SDK (moon generate api-sdk / php-api-sdk, generate-api), changing the SDK generator or api-client, or making one API call another through its PHP SDK.
---

# API SDKs

## TypeScript SDKs

Every API's TypeScript SDK follows one norm, so that they all expose the same client:

- `libs/typescript/<api>-api-sdk`, project `typescript-<api>-api-sdk`, package
  `@lychen/typescript-<api>-api-sdk`, tag `api-sdk` (tasks in `.moon/tasks/tag-api-sdk.yml`).
- `@hey-api/openapi-ts` generates it in `generated/<api>-api/` (never edit it): the types, one
  `<Api>Api` class holding every operation, and the bundled fetch client. Hand-written additions
  sit next to `generated/` (e.g. tera's `enums.ts`).
- Its `openapi-ts.config.ts` only calls `defineApiSdkConfig({ api, input })` from
  `libs/typescript/api-sdk-config`: the one configuration of every SDK (plugins, spec patches) and
  the only place `@hey-api/openapi-ts` is pinned. Change the generator there, never in one SDK.
- Its front lib's `use<Api>Api()` (`libs/vue/<api>-api`, see "API front libs" in the root CLAUDE.md) sets up its
  client with `createApiClient(createClient, { baseUrl, bearerToken? })` (`libs/typescript/api-client`).
  Every API's client therefore rejects on non-2xx responses and runs the same default
  interceptors (`defaultInterceptors()`): the JSON-LD / Merge Patch `Content-Type` of a write
  without one, and an `Error` naming the URL and status, the response's body as its `cause`. A
  caller reads that body with `readApiStatus(error)` and `readApiViolations(error)` /
  `readApiFieldErrors(error, byCode)` (a 422's violations) from the same lib, never from the message.
- The bearer token is opt-in and knows no identity provider: `bearerToken` takes any function
  that gives the token, or undefined to send none, and adds `Authorization: Bearer <token>`
  (`bearerToken.ts`). The apps pass `getAccessToken` from `libs/vue/zitadel`.
- An API changes its own interceptors with
  `interceptors: (defaults) => ({ request: [...defaults.request, mine] })` (complete, filter or
  replace a list) and passes any other client option in `config`. Change a default in
  `libs/typescript/api-client`, for every API, never in one `use<Api>Api()`.

```bash
moon run typescript-tera-api-sdk:generate-api                        # From the monorepo API (export-openapi first)
moon run typescript-tera-api-sdk:generate-api-from-url -- <spec URL> # From a running API, e.g. https://<host>/api/docs.jsonopenapi
moon generate api-sdk -- --api flora                                 # New SDK of the monorepo project flora-api
moon generate api-sdk -- --api <name> --url <spec URL>               # New SDK of an API outside the monorepo
```

After `moon generate api-sdk`, `moon run typescript-<api>-api-sdk:generate-api` installs the new
workspace and generates the SDK. Add a `.github/workflows/openapi-sdk-sync-<api>.yml` caller for a
monorepo API, and scaffold its PHP SDK too (next section): the caller checks both. Generation stays
manual (`docs/decouple-apis-from-frontends.md`): commit the regenerated SDK when the frontends
should adopt the new contract.

## PHP API SDKs

An API calls another through that API's PHP SDK, never by hand-written HTTP, with the norm of the
TypeScript SDKs:

- `libs/php/<api>-api-sdk`, project `lychen-php-<api>-api-sdk`, package `lychen/<api>-api-sdk`,
  tag `api-sdk` (tasks in `.moon/tasks/php-api-sdk.yml`: `generate-api`, `generate-api-from-url`).
- JanePHP generates it in `generated/` (never edit it), namespace `Lychen\<Api>ApiSdk\Generated`:
  one `Client` holding every operation, named as in the TypeScript SDK (`apiPlantsUlidGet()`),
  the models of the schemas with their Symfony Serializer normalizers, and the exceptions. A
  hand-written addition sits in `src/`, under `Lychen\<Api>ApiSdk\` (add it to the autoload).
- Its `jane-openapi.php` only calls `defineApiSdkConfig(api: …, input: …)` from
  `libs/php/api-sdk-config`: the one configuration of every PHP SDK (options, spec patches) and the
  only place JanePHP is pinned, in the image it runs from (`Dockerfile`, `composer.lock`,
  `.moon/scripts/jane-openapi.sh`: Docker, no PHP on the host). Change the generator there, never
  in one SDK. Its spec patches are the PHP side's: OpenAPI 3.2 read as 3.1, array filters written
  `city[0]=a&city[1]=b`, no documented default sent.
- Every call answers or throws, at the call: a documented error status throws its own exception
  (`ApiPlantsUlidGetNotFoundException`, a `NotFoundException`), any other non-2xx a
  `BadResponseException`, all an `ApiException` holding the response. Writes send the
  `Content-Type` of their spec (JSON-LD, Merge Patch). A property a response leaves out stays
  uninitialized: read it with `??` or `isset()`.
- The calling API gives the SDK its Symfony HttpClient: a scoped client (`framework.php`:
  `base_uri` from an env var, headers, a fixed `auth_bearer`), and the `Client` as a service on it,
  `->factory([Client::class, 'create'])->args([service('flora.client')])` (tera-api's
  `services.php`). `create()` takes decorators of that client as its second argument.
- One class of the calling API wraps the SDK and maps its models to its own, as the frontends'
  endpoint composables do: tera-api's `Service/Flora/FloraPlantClient`, the seam its tests mock.
  The API declares the SDK in its `moon.yml` `dependsOn`, as any PHP library ("Monorepo Wiring" in the root CLAUDE.md).

```bash
moon run lychen-php-tera-api-sdk:generate-api                        # From the monorepo API (export-openapi first)
moon run lychen-php-tera-api-sdk:generate-api-from-url -- <spec URL> # From a running API, the URL fetched on the host
moon generate php-api-sdk -- --api flora                             # New PHP SDK of the monorepo project flora-api
moon generate php-api-sdk -- --api <name> --url <spec URL>           # New PHP SDK of an API outside the monorepo
```

An SDK's change marks the APIs that depend on it affected: committing a regenerated SDK is what
makes them adopt the new contract (and redeploy), as for the frontends.
