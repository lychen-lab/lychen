# Myko

Lychen's mushroom cultivation product. What it does: [`docs/myko/spec.fr.md`](../../docs/myko/spec.fr.md).
How it is built: [`CLAUDE.md`](CLAUDE.md).

## In brief

```
projects/myko/app                   Vue 3 PWA: the screens (views/), routes, sign-in
  ├─ libs/vue/myko                  domain components: forms, QR code, label sheets
  └─ libs/vue/myko-api              one composable per endpoint (queries, mutations, mappers)
       └─ libs/typescript/myko-api-sdk   the API's generated TypeScript SDK (never edited)
            │  the Zitadel token
projects/myko/api                   Symfony + API Platform + PostgreSQL: resources in
                                    src/Api/Resource/, the log lifecycle in src/Workflow/
```

## Running it locally, with the demo data

[Getting started](../../docs/getting-started.md) gives the steps that every product shares (tools,
`/etc/hosts`, certificates, where the Zitadel values are). Myko's own:

1. Set the Zitadel variables of both sides. The API's `ZITADEL_*` and `CORS_ALLOW_ORIGIN` (locally
   `^https://localhost:5820$`) go in `projects/myko/api/.env.local`, the app's `VITE_*` variables in
   `projects/myko/app/.env.development.local` (tables below), with the two Zitadel applications of
   "To create, in this order" (step 1, `https://localhost:5820` URIs). The API checks a Zitadel token on every endpoint but `/api/docs`, so the app
   shows data only for a real sign-in: the fake login ("Signing in without Zitadel") sends no token
   and the API answers 401.
2. `moon run myko-api:dev` starts the API (address and ports below). It answers at
   `https://api.myko.lychen.local:32443` only (its `SERVER_NAME`; `localhost` is refused), the
   address the app calls in development (`.env.development`), so `/etc/hosts` needs
   `127.0.0.1 api.myko.lychen.local`. Its certificate comes from the container's own Caddy
   authority: open `https://api.myko.lychen.local:32443/api/docs` once in the browser and accept it.
3. From `projects/myko/api`, load the demo data (`src/Story/DemoStory.php`; local runs only,
   loading it again changes nothing):

   ```bash
   docker compose -p myko-api run --rm api bin/console foundry:load-fixtures demo --append
   ```

   With `ZITADEL_DOMAIN` and `ZITADEL_MTOM_PAT` set, it belongs to the shared test account
   `person-1`: sign in as `person-1@fake.lychen.org`, whose password is `TestAccounts::PASSWORD`
   (`libs/php/zitadel`). Without them it goes to a fictional `demo` person nobody can sign in as.

4. `moon run myko-app:dev` starts the app (address below).

## API (`projects/myko/api`, `myko-api`)

```bash
moon run myko-api:dev         # https://api.myko.lychen.local:32443, PostgreSQL on localhost:23432
moon run myko-api:lint        # Doctrine schema validation, then PHPStan
moon run myko-api:format      # php-cs-fixer (root config)
moon run myko-api:test        # whole PHPUnit suite
```

### Environment variables

`.env` only names them: set the values in `.env.local` (dev), the compose environment, or the
deployment. None of them is needed by the tests (`.env.test`, `actingAs()`). The examples are
staging values, with the hosts suggested in "Deploying to staging" below.

| Variable                                     | What for                                                                                                                                                                             | Example (staging)                                                |
| -------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | ---------------------------------------------------------------- |
| `APP_ENV`, `APP_SECRET`                      | Symfony environment and secret.                                                                                                                                                      | `prod`, 32 random hex characters (`openssl rand -hex 16`)        |
| `DATABASE_URL`                               | PostgreSQL. Built by `compose.yml` from `POSTGRES_*` below.                                                                                                                          | —                                                                |
| `REDIS_URL`                                  | Cache. Set by `compose.yml` (its own `redis` service).                                                                                                                               | —                                                                |
| `MESSENGER_TRANSPORT_DSN`                    | Central RabbitMQ (`projects/common/rabbitmq`), as the `myko` user: queue `myko.events`, routing keys `myko.*`. Defaults to `amqp://myko:myko@rabbitmq:5672/lychen` in `compose.yml`. | `amqp://myko:<RABBITMQ_MYKO_PASSWORD>@<broker host>:5672/lychen` |
| `CORS_ALLOW_ORIGIN`                          | Origins allowed to call the API (the Myko app), a regular expression.                                                                                                                | `^https://staging\.myko\.lychen\.org$`                           |
| `MAILER_DSN`                                 | Outgoing mail (mailpit locally). Myko sends none yet.                                                                                                                                | `null://null`                                                    |
| `SENTRY_DSN`                                 | Error reporting, production only.                                                                                                                                                    | empty on staging                                                 |
| `ZITADEL_DOMAIN`                             | Zitadel instance that issues the users' tokens, without a trailing slash.                                                                                                            | `https://staging.account.lychen.org`                             |
| `ZITADEL_CLIENT_ID`, `ZITADEL_CLIENT_SECRET` | The API's Zitadel application (token introspection, HTTP Basic).                                                                                                                     | `<client id from Zitadel>`, the secret Zitadel shows once        |
| `ZITADEL_MTOM_PAT`                           | Dev only: personal access token of a machine user (Org Owner) that creates the shared test accounts (`TestAccountFixtures`, skipped when empty).                                     | empty on staging                                                 |

To set in Dokploy, read by `compose.yml` itself (interpolated, never seen by Symfony as such; the
few others it reads, `TRUSTED_*` and `POSTGRES_VERSION`/`POSTGRES_CHARSET`, keep their defaults):

| Variable                                            | What for                                                                                                                 | Example (staging)                                               |
| --------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------ | --------------------------------------------------------------- |
| `IMAGES_PREFIX`, `IMAGE_TAG`                        | The image, `${IMAGES_PREFIX}myko-api:${IMAGE_TAG}`. The pipeline pins `IMAGE_TAG` to the commit.                         | `ghcr.io/lychen-lab/lychen/`; `IMAGE_TAG` is set by each deploy |
| `SERVER_NAME`                                       | Addresses Caddy answers on (`compose.yml` adds `php:80`). Behind Dokploy's proxy, which ends TLS: plain HTTP on port 80. | `:80`                                                           |
| `POSTGRES_DB`, `POSTGRES_USER`, `POSTGRES_PASSWORD` | The stack's own PostgreSQL, created on first start. Local defaults otherwise: set the password.                          | `app`, `myko`, a random password                                |

## App (`projects/myko/app`, moon id `myko-app`)

```bash
moon run myko-app:dev      # https://localhost:5820
moon run myko-app:lint     # vue-tsc, then ESLint
moon run myko-app:build
moon run myko-app:docker-build
moon run myko-tests-e2e:test-e2e   # the main journey (Playwright), on http://localhost:5821
```

The main journey (`projects/myko/tests-e2e`, also run by `QG | Gate` when affected) starts the app's
dev server itself, with the fake login, and answers the API in memory: it needs neither the API nor
a Zitadel. From `projects/myko/tests-e2e`, `npx playwright test` does the same (the first time,
`npx playwright install chromium`).

### Environment variables

The app reads them at runtime, as Espace does: `.env` maps each `VITE_*` variable to a
`${…}` placeholder, the build writes them to `dist/config.js`, and the image's entrypoint fills
them in from the container's environment. In development, Vite takes them from the shell or from
`projects/myko/app/.env.development.local` (git-ignored). A missing value breaks neither the
build nor the tests: without Zitadel (unset, or still the `${ZITADEL_ISSUER}` and `${ZITADEL_CLIENT_ID}`
placeholders, or an issuer that is not an http(s) address), the sign-in screen (`/sign-in`) says that
sign-in is not configured.

| Variable (container)          | In the app                         | What it is for                                                                    | Example (staging)                     |
| ----------------------------- | ---------------------------------- | --------------------------------------------------------------------------------- | ------------------------------------- |
| `APP_ID`                      | `VITE_APP_ID`                      | The application's id in the Lychen ecosystem.                                     | `myko-app`                            |
| `MYKO_API_HOST`               | `VITE_MYKO_API_URL`                | Base URL of the Myko API (`projects/myko/api`), in `.env.development` locally.    | `https://staging.api.myko.lychen.org` |
| `MYKO_APP_URL`                | `VITE_MYKO_APP_URL`                | Origin of the QR codes' address. Required in production. See below.               | unset (production only)               |
| `ZITADEL_ISSUER`              | `VITE_ZITADEL_ISSUER`              | URL of the Zitadel instance (OIDC issuer).                                        | `https://staging.account.lychen.org`  |
| `ZITADEL_CLIENT_ID`           | `VITE_ZITADEL_CLIENT_ID`           | Client id of Myko's Zitadel application (PKCE, user agent).                       | `<client id from Zitadel>`            |
| `ZITADEL_PROJECT_RESOURCE_ID` | `VITE_ZITADEL_PROJECT_RESOURCE_ID` | Resource id of the Zitadel project holding that application (audience and roles). | `<project resource id>`               |
| —                             | `VITE_MYKO_FAKE_AUTH`              | Development only: `true` replaces Zitadel with a fake login. See below.           | never set                             |

### Origin of the QR codes

A label's QR code holds `<origin>/l/<log uuid>`, and that address never changes once printed. Set
`MYKO_APP_URL` to the address the labels must open for good (the production origin, say
`https://myko.lychen.org`). The app is served at the root of its domain (`<origin>/`, never `<origin>/myko/`): the QR code
holds the origin alone, and `/l/<log uuid>` must be one of the app's routes there.

Unset (or not an http(s) address), a production build has no origin for the QR codes:
`getMushroomLogQrOrigin()` (`src/config/mushroomLogQrOrigin.ts`) is `undefined`, and a screen that
prints labels must print none, as a label printed with the wrong address would be lost for good.
Only `moon run myko-app:dev` falls back to the origin the app runs on, for local runs.

### Signing in without Zitadel

`VITE_MYKO_FAKE_AUTH=true moon run myko-app:dev` (or the line in `.env.development.local`) swaps
Zitadel for a fake login: "Se connecter" on the sign-in screen (every other screen sends an anonymous
visitor there) signs in a fake "Dev Myko" user, kept in the browser's local storage, and sends no
token to the API; signing out goes back to the sign-in screen. The switch is read behind
`import.meta.env.DEV` (`src/auth/createAuth.ts`) and excluded from the runtime configuration
(`vite.config.ts`), and `vite build` fails outright when it is `true`, so a production bundle
contains neither the fake login nor the variable: after `moon run myko-app:build`,
`grep -rniE --include='*.js' 'fake|MYKO_FAKE_AUTH' projects/myko/app/dist` finds nothing. The source
maps carry the source of `src/auth/createAuth.ts` (the condition and the variable's name), never
that of `src/auth/fake/`.

### Icons

The PWA icons live in `libs/assets/myko/content/icons` (`myko.svg` and what
`moon run myko-app:generate-pwa-assets` makes from it); `assets-sync` links that folder to the app's
`public/icons`.

## Deploying to staging

Myko is not deployed yet: neither `myko-api` nor `myko-app` has the `dokploy` tag or a Dokploy id
(M35 adds them). Everything else is in the repository: what Nathan creates below fills in values,
apart from forwarding the API's Symfony variables (end of step 3).

### Ready in the repository

- **Images**: `moon run myko-api:docker-push` and `moon run myko-app:docker-push`, with
  `IMAGE_PUSH=true` as only Deploy | Staging sets it (`.github/workflows/deploy.yml`), push
  `ghcr.io/lychen-lab/lychen/myko-api:<tag>` (the production stage of `libs/docker/symfony`) and
  `ghcr.io/lychen-lab/lychen/myko-app:<tag>` (Caddy serving `dist/`, `libs/docker/frontend`). Both
  serve the commit they were built from at `/version.txt`, which the staging pipeline polls to check
  that a deploy is live.
- **`projects/myko/api/compose.yml`** and **`projects/myko/app/compose.yml`**, as Tera's, with the
  variables of the tables above. `compose.override.yml` is the local stack only: Dokploy never reads
  it.

### To create, in this order

1. **Zitadel**, in the Lychen project (its resource id is `ZITADEL_PROJECT_RESOURCE_ID`):
   - **The app's application**: type "User Agent", authentication PKCE (response type Code, grant
     types Authorization Code and Refresh Token: the app renews its tokens). Redirect URIs, which
     follow `libs/vue/zitadel` (`@zitadel/vue`, `vue-oidc-client`): `<app origin>/auth/signinwin/zitadel`,
     `<app origin>/auth/signinsilent/zitadel` and `<app origin>/auth/signinpop/zitadel`.
     Post-logout URIs: `<app origin>/` and `<app origin>/auth/signoutpop/zitadel`. One set for
     `https://localhost:5820` and one per deployed origin
     (`https://staging.myko.lychen.org`). Its client id is the app's `ZITADEL_CLIENT_ID`.
   - **The API's application**: type "API", authentication "Basic". Its client id and secret are
     the API's `ZITADEL_CLIENT_ID` and `ZITADEL_CLIENT_SECRET`: the API introspects every token with
     them.
   - **Scopes**: nothing to configure. Both applications go in the same project, so that the API
     can introspect the app's tokens.
   - **Roles**: none. Myko v0 only needs a signed-in user; every person sees only their own data.
2. **RabbitMQ**, on the deployed central broker (`common-rabbitmq`): add `myko` to its
   `RABBITMQ_SERVICES` and set `RABBITMQ_MYKO_PASSWORD` (`docs/deployment.md`, "Central RabbitMQ"):
   that creates the `myko` user and the `myko.events` queue. Attach the `myko-api` compose to the
   broker's Docker network too.
3. **Dokploy**, two Compose services, as Tera's:

   | Service    | Compose file                    | Domain (a suggestion)                     | Environment                                                                                                                                                     |
   | ---------- | ------------------------------- | ----------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------- |
   | `myko-api` | `projects/myko/api/compose.yml` | `staging.api.myko.lychen.org` → `api`, 80 | `IMAGES_PREFIX`, `SERVER_NAME`, `POSTGRES_USER`, `POSTGRES_PASSWORD`, `MESSENGER_TRANSPORT_DSN`, and the API's Symfony variables of the first table (see below) |
   | `myko-app` | `projects/myko/app/compose.yml` | `staging.myko.lychen.org` → `app`, 80     | `APP_ID`, `MYKO_API_HOST`, `ZITADEL_ISSUER`, `ZITADEL_CLIENT_ID`, `ZITADEL_PROJECT_RESOURCE_ID`                                                                 |

   Secrets among them: `APP_SECRET`, `POSTGRES_PASSWORD`, the broker password in
   `MESSENGER_TRANSPORT_DSN`, `ZITADEL_CLIENT_SECRET`.

   The API's `compose.yml` is Tera's as is: it hands the containers only `DATABASE_URL`,
   `MESSENGER_TRANSPORT_DSN`, `REDIS_URL`, `SERVER_NAME` and `TRUSTED_*` (nothing in Myko reads the
   last ones), and the image bakes in empty values for the other Symfony variables. So the other
   variables of the first table (`APP_SECRET`, `CORS_ALLOW_ORIGIN`, `ZITADEL_*`…) set in Dokploy do
   not reach the API. M35 adds them to the compose's `api-environment`, taking care that an empty
   default does not override a developer's `.env.local`.

4. **GitHub**, in the `staging` environment: the composes' ids as the secrets `MYKO_API_DOKPLOY_ID`
   and `MYKO_APP_DOKPLOY_ID`, and the addresses as the variables `MYKO_API_URL` and `MYKO_APP_URL`,
   which the pipeline's version check reads (not the app container's `MYKO_APP_URL`). See
   `docs/deployment.md`.
5. **Hand over** the two compose ids and the hosts chosen: M35 then adds the `dokploy` tag (and
   `version` for the releases), names the two secrets in both deploy workflows (see
   `docs/deployment.md`) and checks the first deploy.

Before printing labels for good, set the app container's `MYKO_APP_URL` to the production origin: a
QR code never changes once printed ("Origin of the QR codes").
