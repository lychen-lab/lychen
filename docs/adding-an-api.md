# Adding an API

Every step and every file to touch, in order, for the API of a new domain. `<domain>` is its name in
kebab-case (`kolo`), which makes `<domain>-api` its moon id, and `<DOMAIN>` the same in upper case
with `_` for `-`. The rules behind each step are in the [conventions](conventions/backend.md); this
page only says where they apply.

No template exists: `projects/myko/api` is the one to copy. Its SDKs do have generators. Steps 1 to
5 give an API that runs locally and passes the CI, 6 and 7 what the frontends and the other APIs
need, 8 its deployment, which can come later. Only the lists of the broker and of the Mercure hub,
in step 2, [touch what is already deployed](#before-merging-step-2).

## 1. Copy the project

From the repository's root, the committed files only (no `vendor/`, no `.env.local`):

```bash
git archive --prefix=projects/<domain>/api/ HEAD:projects/myko/api | tar x -m
```

**Remove what is Myko's**:

- in `src/`, everything but `Kernel.php`, `Controller/DefaultController.php`, the `Person` entity
  with its repository and factory, and `DataFixtures/TestAccountFixtures.php`;
- the files of `migrations/`;
- the tests, but `tests/bootstrap.php`, `DefaultTest.php` and `DefaultSecurityTest.php`;
- `config/packages/workflow.php` and its folder, until the API's first workflow.

Keep `symfony.lock`: without it, Composer's Flex applies every recipe again, over the `.php`
configuration. `phpstan-baseline.neon` stays empty.

**Rename the rest.** `git grep --untracked -il myko projects/<domain>/api` must name nothing in the
end but `openapi_docs.json`, which step 2 exports again:

| File                                                                                             | What to change                                                                                                                                                                                                        |
| ------------------------------------------------------------------------------------------------ | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `moon.yml`                                                                                       | `id: <domain>-api`, `project.description`, the comment on the tags. Keep `symfony`, `docker` and `compose-local`; `dokploy` and `version` come with the deployment, `mco` is the [MCO demo](#optional-the-mco-demo)'s |
| `compose.yml`                                                                                    | The image (`<domain>-api`, three times) and the user of `MESSENGER_TRANSPORT_DSN` (`amqp://<domain>:<domain>@…`)                                                                                                      |
| `compose.override.yml`                                                                           | `name: <domain>-api`, `SERVER_NAME` (`api.<domain>.lychen.local, api:80`) and the four host ports                                                                                                                     |
| `.env.test`                                                                                      | The host name of `DATABASE_URL`, the user of `MESSENGER_TRANSPORT_DSN`                                                                                                                                                |
| `composer.json`                                                                                  | `name: lychen/<domain>-api`                                                                                                                                                                                           |
| `config/services.php`                                                                            | The `lychen.service` parameter: it names the queue and the routing keys                                                                                                                                               |
| `config/packages/lychen_event_bus.php`                                                           | `producer`                                                                                                                                                                                                            |
| `config/packages/api_platform.php`                                                               | `title`                                                                                                                                                                                                               |
| `config/packages/messenger.php`, the compose files, `src/Entity/Person.php`, `src/DataFixtures/` | The comments                                                                                                                                                                                                          |
| `tests/Functional/DefaultTest.php`                                                               | The title it expects                                                                                                                                                                                                  |
| `frankenphp/Caddyfile.d/extra/<domain>-api.Caddyfile`                                            | The file's name and the site's: the one other APIs call it by                                                                                                                                                         |

What it shares with the other APIs is not copied but imported or built in: the Symfony configuration
([lychen/config](../libs/php/config/README.md)), the Dockerfile (`libs/docker/symfony`), the
Caddyfile ([`libs/caddy`](../libs/caddy/README.md)), the tasks (`.moon/tasks/tag-symfony.yml`).

## 2. Register it locally

- **Ports**: take four that nothing uses and add them to
  [the registry](getting-started.md#local-ports), with `api.<domain>.lychen.local` in the same
  page's `/etc/hosts` block.
- **RabbitMQ**: add `<domain>` to the default of `RABBITMQ_SERVICES` in
  `projects/common/rabbitmq/entrypoint.sh` and in [deployment.md](deployment.md#central-rabbitmq).
  It creates its user and its `<domain>.events` queue at the broker's next start
  (`docker compose -p common-rabbitmq restart`). The events of other APIs it handles go in
  `projects/common/rabbitmq/subscriptions.conf`, one line each.
- **Events it publishes**: a library of examples, `libs/events/<domain>`
  ([its README](../libs/events/README.md#adding-an-event)).
- **Mercure**, only if it publishes real-time updates: add `<domain>` to the default of
  `MERCURE_TENANTS` in `projects/common/mercure/entrypoint.sh` and in
  [deployment.md](deployment.md#central-mercure-hub), which gives it development keys, then follow
  [espace's example](deployment.md#how-an-api-publishes-the-espace-example).
- **Excluded folder** of the JetBrains IDEs: a line for its `var/` in `.idea/lychen.iml`. VSCode's
  settings cover every API.

Then, the `docker compose` commands from `projects/<domain>/api`:

```bash
# Builds the image, installs the Composer packages, starts the stack
moon run <domain>-api:dev
# The lock takes the new name
docker compose -p <domain>-api run --rm api composer update --lock
docker compose -p <domain>-api run --rm api bin/console doctrine:migrations:diff
docker compose -p <domain>-api run --rm api bin/console doctrine:migrations:migrate -n
# openapi_docs.json, then docs/projects.md
moon run <domain>-api:export-openapi
moon run workspace-checks:project-catalogue
```

The first migration creates the tables of `Person`, of the event bus and of Messenger: until it has
run, `worker` and `outbox-relay` fail and restart. Commit the entries that `composer update` may add
to `symfony.lock`.

### Before merging step 2

The broker and the hub are deployed (`common-rabbitmq`, `common-mercure`): merging a change to their
folder redeploys them, on staging at once and in production with the next deployment, with the new
default list, unless their Dokploy compose sets its own. So before the merge, in the environment of
these two composes, on staging then in production:

- **RabbitMQ**: set `RABBITMQ_<DOMAIN>_PASSWORD`. Without it, the broker creates the new user with
  its name as password, and only logs a warning.
- **Mercure**, if its list changed: either set `MERCURE_TENANTS` to the tenants already served
  there, leaving `<domain>` out until [step 8](#8-deploy-it), or set both keys of the new one now
  (`MERCURE_<DOMAIN>_PUBLISHER_JWT_KEY` and `MERCURE_<DOMAIN>_SUBSCRIBER_JWT_KEY`). With neither,
  the hub refuses to start, which stops the live updates of every product, and only its logs say so
  ([why](deployment.md#central-mercure-hub)).

## 3. Sign-in

In the Zitadel console ([where](getting-started.md#3-zitadel-values)), in the Lychen project: an
application of type "API", with the authentication "Basic", for the API, and one of type "User
Agent" with PKCE for its app. [Myko's README](../projects/myko/README.md#to-create-in-this-order)
gives every setting. Their values go in git-ignored files, never in the repository. The tests need
none.

## 4. Tests and static analysis

- `phpunit.xml.dist` declares a suite only once its directory exists: `tests/Functional` and
  `tests/Security`, then `tests/Unit` with the first unit test.
- `moon run <domain>-api:lint`, `moon run <domain>-api:format` and `moon run <domain>-api:test`.
- A PHP library that only this API uses is analysed by it: add it to the `paths` of its
  `phpstan.dist.neon` ([rule](conventions/tasks.md)).

## 5. Document it

- `projects/<domain>/CLAUDE.md`, as [Flora's](../projects/flora/CLAUDE.md): what it is, what to read
  first, its projects and libraries.
- The "Required reading" list of the root `CLAUDE.md`, and [the index](README.md).
- A longer document, when one is needed, in `docs/<domain>/`.

## 6. Its SDKs

Both, even before another API calls it, so that the CI compares each with the specification:

```bash
# libs/typescript/<domain>-api-sdk and libs/php/<domain>-api-sdk
moon generate api-sdk -- --api <domain>
moon generate php-api-sdk -- --api <domain>
moon run typescript-<domain>-api-sdk:generate-api
moon run lychen-php-<domain>-api-sdk:generate-api
moon run workspace-checks:project-catalogue
```

Commit what they generate, `openapi_docs.json`, `yarn.lock` and the root `tsconfig.json` included.
There is nothing to register for `OpenAPI | SDK sync`
(`.github/workflows/openapi-sdk-sync.yml`): it finds every `projects/*/api` and its SDKs by their
paths. Norms: [API SDKs](conventions/api-sdks.md), [PHP API SDKs](conventions/php-api-sdks.md).

An API that calls this one declares `lychen-php-<domain>-api-sdk` in its `moon.yml` and wraps it in
one class of its own.

## 7. Its front lib

`libs/vue/business/<domain>/api`, when the first frontend needs it: copy `libs/vue/business/flora/api`
(`moon generate vue-lib` only writes to `libs/vue/<name>`) and rename it, moon id
`vue-business-<domain>-api`, package `@lychen/vue-business-<domain>-api`.
[The norm](conventions/api-front-libs.md) gives its content:

- `moon.yml` `dependsOn` and `package.json` `dependencies`, the same list: `typescript-api-client`,
  `typescript-<domain>-api-sdk` and `vue-api-query`, plus `typescript-<domain>` if it uses it.
  `@tanstack/vue-query` and `vue` as `catalog:`.
- `package.json` `exports`: `"./endpoints/*": "./endpoints/*/index.ts"`, and never the client.
- `env.d.ts`: `VITE_<DOMAIN>_API_URL`, the only variable it reads.
- `client/use<Domain>Api.ts`: the SDK on `createApiClient`, with `configuredBearerToken`.
- `endpoints/<resource>/`: `queryKeys.ts` and one folder per endpoint.

The components declare the data they need themselves: there is no central model. The frontend that
uses the lib sets `VITE_<DOMAIN>_API_URL` in its `.env` (a `${<DOMAIN>_API_URL}` placeholder) and its
`src/vite-env.d.ts`, and gives its token in `main.ts` (`configureApiClients`). ESLint's boundary
(`eslint.config.js`) covers every front lib and SDK by its name.

A new domain's libraries (`libs/typescript/<domain>`, `libs/vue/business/<domain>/core`,
`libs/assets/<domain>`) come with its app, and start from its alias in the catalog:
[CONTRIBUTING.md](../CONTRIBUTING.md#-creating-a-new-library).

## 8. Deploy it

[deployment.md](deployment.md) explains each step.

**First, outside the repository**, per environment: `staging` before the PR below is merged, as its
merge deploys the API there and fails without the secret, and `production` before the next
**Deploy | Production**.

- **Zitadel**: the applications of step 3, on that environment's instance.
- **RabbitMQ**: `<domain>` in the `RABBITMQ_SERVICES` of the broker's compose, if it sets one, and
  `RABBITMQ_<DOMAIN>_PASSWORD`. Deploy the broker before the API.
- **Mercure**, if it is a tenant ([every variable](deployment.md#central-mercure-hub)). Deploy the
  hub before the API, then read its logs.
  - On the hub: `<domain>` in `MERCURE_TENANTS`, if its compose sets it;
    `MERCURE_<DOMAIN>_PUBLISHER_JWT_KEY` and `MERCURE_<DOMAIN>_SUBSCRIBER_JWT_KEY`, a random key of
    32 bytes or more each; `MERCURE_<DOMAIN>_EXTRA_DIRECTIVES`, with at least
    `cors_origins https://<app host>`, as the hub refuses every browser by default.
  - On the API: the same two keys, as `MERCURE_JWT_SECRET` and `MERCURE_SUBSCRIBER_JWT_SECRET`;
    `MERCURE_URL`, where it publishes (`http://<hub host>/<domain>/.well-known/mercure`, on the
    Docker network they share); `MERCURE_PUBLIC_URL`, where browsers connect: the hub's
    `MERCURE_PUBLIC_ORIGIN` followed by `/<domain>/.well-known/mercure`, or the hub answers
    `401 invalid_token`.
- **Dokploy**: a Compose service on `projects/<domain>/api/compose.yml`, its environment and its
  domain, on the broker's and the hub's Docker networks too. The copied `compose.yml` gives the
  containers only some of the Symfony variables:
  [Myko's README](../projects/myko/README.md#to-create-in-this-order) says which are missing.
- **GitHub Environment**: the secret `<DOMAIN>_API_DOKPLOY_ID`, and the variable `<DOMAIN>_API_URL`,
  the address where the pipeline checks that the new version is live.

**Then, in the repository**, in one PR:

- `projects/<domain>/api/moon.yml`: the tags `dokploy` and `version`.
- `.github/workflows/deploy.yml` and `.github/workflows/deploy-prod.yml`: the secret
  `<DOMAIN>_API_DOKPLOY_ID`, by its name, in the `env` of the step that lists the others. Never
  `toJSON(secrets)`.
- `docs/deployment.md`: the lists of the projects that are deployed and of those that are not.

## What catches a miss

`moon run workspace-checks:lint` runs, as the QG does on every PR:

| Check                    | Fails when                                                                                   |
| ------------------------ | -------------------------------------------------------------------------------------------- |
| `project-catalogue`      | A project has no description, or `docs/projects.md` is out of date                           |
| `phpunit-suites`         | A test is in no suite that the QG runs                                                       |
| `php-libraries-analysed` | A PHP library is analysed by no API, or by several                                           |
| `event-examples`         | An event has no example, or an example no event                                              |
| `lib-paths`, `lib-deps`  | A library's path, id and package name disagree, or its declared dependencies and its imports |
| `frontend-stack`         | A TypeScript project does not set `stack: frontend`                                          |
| `yarn-constraints`       | A `package.json` breaks the rules of the [toolchain](conventions/toolchain.md)               |
| `deploy-tags`            | A deployed project lacks a tag, a source of its image or its secret in a workflow            |
| `deploy-deps`            | A change to a project that is not deployed would redeploy the API                            |

Nothing checks the ports, the broker's and the hub's lists, the `/etc/hosts` block or the Dokploy
side.

## Optional: the MCO demo

The local PostgreSQL MCO stack takes an API that has the `mco` tag and a `compose.mco.yml`:
[its guide](../projects/common/mco/README.md#6-ajouter-une-instance), in French, gives the steps.
