---
paths:
  - 'libs/php/*-api-sdk/**'
  - 'libs/php/api-sdk-config/**'
  - '.moon/tasks/php-api-sdk.yml'
  - '.moon/scripts/jane-openapi.sh'
  - 'projects/*/api/{composer.json,moon.yml}'
  - 'projects/*/api/config/packages/framework.php'
---

# PHP API SDKs

An API calls another through that API's PHP SDK, never by hand-written HTTP, with the norm of the
TypeScript SDKs:

- `libs/php/<api>-api-sdk`, project `lychen-php-<api>-api-sdk`, package `lychen/<api>-api-sdk`,
  tag `api-sdk` (tasks in `.moon/tasks/php-api-sdk.yml`: `generate-api`, `generate-api-from-url`).
- JanePHP generates it in `generated/` (never edit it), namespace `Lychen\<Api>ApiSdk\Generated`:
  one `Client` holding every operation, named as in the TypeScript SDK (`apiPlantsUuidGet()`),
  the models of the schemas with their Symfony Serializer normalizers, and the exceptions. A
  hand-written addition sits in `src/`, under `Lychen\<Api>ApiSdk\` (add it to the autoload).
- Its `jane-openapi.php` only calls `defineApiSdkConfig(api: …, input: …)` from
  `libs/php/api-sdk-config`: the one configuration of every PHP SDK (options, spec patches) and the
  only place JanePHP is pinned, in the image it runs from (`Dockerfile`, `composer.lock`,
  `.moon/scripts/jane-openapi.sh`: Docker, no PHP on the host). Change the generator there, never
  in one SDK. Its spec patches are the PHP side's: OpenAPI 3.2 read as 3.1, a filter and its array
  twin (`city`, `city[]`) one argument written `city=a` or `city[0]=a&city[1]=b`, no documented
  default sent.
- Every call answers or throws, at the call: a documented error status throws its own exception
  (`ApiPlantsUuidGetNotFoundException`, a `NotFoundException`), any other non-2xx a
  `BadResponseException`, all an `ApiException`. A network failure or a body that does not decode
  throws something else: catch what `FloraPlantClient` catches. Writes send the `Content-Type` of
  their spec (JSON-LD, Merge Patch). A property a response leaves out stays uninitialized (read it
  with `??` or `isset()`), unless the spec gives it a default, which it then reads as.
- The calling API gives the SDK its Symfony HttpClient: a scoped client (`framework.php`:
  `base_uri` from an env var, headers, an `auth_bearer` if the API needs one), and the `Client` as a
  service on it, `->factory([Client::class, 'create'])->args([service('flora.client')])` (tera-api's
  `services.php`). `create()` takes decorators of that client as its second argument.
- One class of the calling API wraps the SDK and maps its models to its own, as the frontends'
  endpoint composables do: tera-api's `Service/Flora/FloraPlantClient`, the seam its tests mock.
  The API declares the SDK in its `moon.yml` `dependsOn`, as any PHP library ([Monorepo
  wiring](monorepo-wiring.md)).

```bash
moon run lychen-php-tera-api-sdk:generate-api                        # From the monorepo API (export-openapi first)
moon run lychen-php-tera-api-sdk:generate-api-from-url -- <spec URL> # From a running API, the URL fetched on the host
moon generate php-api-sdk -- --api flora                             # New PHP SDK of the monorepo project flora-api
moon generate php-api-sdk -- --api <name> --url <spec URL>           # New PHP SDK of an API outside the monorepo
moon run workspace-checks:project-catalogue                          # After a new SDK: lists it in docs/projects.md
```

An SDK's change marks the APIs that depend on it affected: committing a regenerated SDK is what
makes them adopt the new contract (and redeploy), as for the frontends. A change to the API
itself still marks them affected too: each SDK's `generate-api` depends on the API's
`export-openapi`, which runs in CI (`deploy-deps` exempts that edge, a known gap).
