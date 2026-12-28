---
paths:
  - 'libs/typescript/*-api-sdk/**'
  - 'libs/typescript/{api-client,api-sdk-config}/**'
  - 'libs/vue/business/*/api/**'
  - '.moon/tasks/tag-api-sdk.yml'
---

# API SDKs

Every API's TypeScript SDK follows one norm, so that they all expose the same client:

- `libs/typescript/<api>-api-sdk`, project `typescript-<api>-api-sdk`, package
  `@lychen/typescript-<api>-api-sdk`, tag `api-sdk` (tasks in `.moon/tasks/tag-api-sdk.yml`).
- `@hey-api/openapi-ts` generates it in `generated/<api>-api/` (never edit it): the types, one
  `<Api>Api` class holding every operation, and the bundled fetch client. A hand-written
  addition sits next to `generated/`, listed with `./generated/*` in the package.json `exports`.
- Its `openapi-ts.config.ts` only calls `defineApiSdkConfig({ api, input })` from
  `libs/typescript/api-sdk-config`: the one configuration of every SDK (plugins, spec patches) and
  the only place `@hey-api/openapi-ts` is pinned. One of its patches declares the `uuid` of every
  returned resource (`.jsonld` schemas) required, which API Platform documents as nullable. Change
  the generator there, never in one SDK.
- Its front lib's `use<Api>Api()` (`libs/vue/business/<api>/api`, see [the front's business
  libraries](api-front-libs.md))
  sets up its client with `createApiClient(createClient, { baseUrl, bearerToken? })`
  (`libs/typescript/api-client`). Every API's client therefore rejects on non-2xx responses and
  runs the same default interceptors (`defaultInterceptors()`): the JSON-LD / Merge Patch
  `Content-Type` of a write without one, and an `Error` naming the URL and status, the response's
  body as its `cause`. A caller reads that body with `readApiStatus(error)` and
  `readApiViolations(error)` / `readApiFieldErrors(error, byCode)` (a 422's violations) from the
  same lib, never from the message.
- The bearer token is opt-in and knows no identity provider: `bearerToken` takes any function
  that gives the token, or undefined to send none, and adds `Authorization: Bearer <token>`
  (`bearerToken.ts`). The app gives it, never the libs: its `main.ts` calls
  `configureApiClients({ bearerToken: auth.getAccessToken })` before it mounts, and every
  `use<Api>Api()` passes `bearerToken: configuredBearerToken`, both from `libs/typescript/api-client`.
  No API front lib imports `libs/vue/zitadel`.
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
workspace and generates the SDK, then `moon run workspace-checks:project-catalogue` lists it in
`docs/projects.md`. Scaffold its PHP SDK too ([PHP API SDKs](php-api-sdks.md)): `OpenAPI | SDK sync`
(`.github/workflows/openapi-sdk-sync.yml`) reports the drift of both SDKs of every monorepo API a PR
affects, with nothing to add per API. Generation stays manual
(`docs/decouple-apis-from-frontends.md`): commit the regenerated SDK when the frontends should adopt
the new contract.
