# Myko

Lychen's mushroom cultivation product. What it does: [`docs/myko/spec.fr.md`](../../docs/myko/spec.fr.md).
How it is built: [`CLAUDE.md`](CLAUDE.md).

## API (`projects/myko/api`, `myko-api`)

```bash
moon myko-api:dev             # http://localhost:8082, PostgreSQL on localhost:23432
moon myko-api:lint            # Doctrine schema validation, then PHPStan
moon myko-api:format          # php-cs-fixer (root config)
moon myko-api:test            # whole PHPUnit suite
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
| `ZITADEL_DOMAIN`                             | Zitadel instance that issues the users' tokens, without a trailing slash.                                                                                                            | `https://auth.lychen.org`                                        |
| `ZITADEL_CLIENT_ID`, `ZITADEL_CLIENT_SECRET` | The API's Zitadel application (token introspection, HTTP Basic).                                                                                                                     | `345678901234567890@lychen`, the secret Zitadel shows once       |
| `ZITADEL_MTOM_PAT`                           | Personal access token of the machine user (Org Owner) that reads Zitadel users and, in dev, creates the shared test accounts (`TestAccountFixtures`, skipped when empty).            | the token Zitadel shows once                                     |

Read by `compose.yml` itself (interpolated, never seen by Symfony as such):

| Variable                                            | What for                                                                                                                                               | Example (staging)                                               |
| --------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------ | --------------------------------------------------------------- |
| `IMAGES_PREFIX`, `IMAGE_TAG`                        | The image, `${IMAGES_PREFIX}myko-api:${IMAGE_TAG}`. The pipeline pins `IMAGE_TAG` to the commit.                                                       | `ghcr.io/lychen-lab/lychen/`; `IMAGE_TAG` is set by each deploy |
| `SERVER_NAME`                                       | Addresses Caddy answers on (`compose.yml` adds `php:80`). Behind Dokploy's proxy, which ends TLS: plain HTTP on port 80. With it, set `TRUSTED_HOSTS`. | `:80`                                                           |
| `TRUSTED_HOSTS`, `TRUSTED_PROXIES`                  | Symfony's trusted hosts and proxies. The defaults derive the hosts from `SERVER_NAME` and trust private IPs.                                           | `^staging\.api\.myko\.lychen\.org\|php$`                        |
| `POSTGRES_DB`, `POSTGRES_USER`, `POSTGRES_PASSWORD` | The stack's own PostgreSQL, created on first start. Local defaults otherwise: set the password.                                                        | `app`, `myko`, a random password                                |
| `POSTGRES_VERSION`, `POSTGRES_CHARSET`              | `DATABASE_URL`'s `serverVersion` and `charset`. Leave the defaults (`18`, `utf8`).                                                                     | —                                                               |

## App (`projects/myko/app`, moon id `myko-app`)

```bash
moon myko-app:dev      # https://localhost:5820
moon myko-app:lint     # vue-tsc, then ESLint
moon myko-app:build
moon myko-app:docker-build
```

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
| `MYKO_API_HOST`               | `VITE_MYKO_API_HOST`               | Base URL of the Myko API (`projects/myko/api`), e.g. `https://localhost:8082`.    | `https://staging.api.myko.lychen.org` |
| `MYKO_APP_URL`                | `VITE_MYKO_APP_URL`                | Origin of the QR codes' address. Required in production. See below.               | unset (production only)               |
| `ZITADEL_ISSUER`              | `VITE_ZITADEL_ISSUER`              | URL of the Zitadel instance (OIDC issuer).                                        | `https://auth.lychen.org`             |
| `ZITADEL_CLIENT_ID`           | `VITE_ZITADEL_CLIENT_ID`           | Client id of Myko's Zitadel application (PKCE, user agent).                       | `345678901234567891@lychen`           |
| `ZITADEL_PROJECT_RESOURCE_ID` | `VITE_ZITADEL_PROJECT_RESOURCE_ID` | Resource id of the Zitadel project holding that application (audience and roles). | `345678901234567000`                  |
| —                             | `VITE_MYKO_FAKE_AUTH`              | Development only: `true` replaces Zitadel with a fake login. See below.           | never set                             |

### Origin of the QR codes

A label's QR code holds `<origin>/l/<log uuid>`, and that address never changes once printed. Set
`MYKO_APP_URL` to the address the labels must open for good (the production origin, say
`https://myko.lychen.org`). The app is served at the root of its domain (`<origin>/`, never `<origin>/myko/`): the QR code
holds the origin alone, and `/l/<log uuid>` must be one of the app's routes there.

Unset (or not an http(s) address), a production build has no origin for the QR codes:
`getMushroomLogQrOrigin()` (`src/config/mushroomLogQrOrigin.ts`) is `undefined`, and a screen that
prints labels must print none, as a label printed with the wrong address would be lost for good.
Only `moon myko-app:dev` falls back to the origin the app runs on, for local runs.

### Signing in without Zitadel

`VITE_MYKO_FAKE_AUTH=true moon myko-app:dev` (or the line in `.env.development.local`) swaps
Zitadel for a fake login: "Se connecter" on the sign-in screen (every other screen sends an anonymous
visitor there) signs in a fake "Dev Myko" user, kept in the browser's local storage, and sends no
token to the API; signing out goes back to the sign-in screen. The switch is read behind
`import.meta.env.DEV` (`src/auth/createAuth.ts`) and excluded from the runtime configuration
(`vite.config.ts`), and `vite build` fails outright when it is `true`, so a production bundle
contains neither the fake login nor the variable: after `moon myko-app:build`,
`grep -rniE --include='*.js' 'fake|MYKO_FAKE_AUTH' projects/myko/app/dist` finds nothing. The source
maps carry the source of `src/auth/createAuth.ts` (the condition and the variable's name), never
that of `src/auth/fake/`.

### Icons

The PWA icons live in `libs/assets/myko/content/icons` (`myko.svg` and what
`moon myko-app:generate-pwa-assets` makes from it); `assets-sync` links that folder to the app's
`public/icons`.

## Deploying to staging

Myko is not deployed yet: neither `myko-api` nor `myko-app` has the `dokploy` tag or a Dokploy id
(M35 adds them). Everything else is in the repository, so that what Nathan creates below only fills
in values.

### Ready in the repository

- **Images**: `moon myko-api:docker-push` and `moon myko-app:docker-push` push
  `ghcr.io/lychen-lab/lychen/myko-api:<tag>` (the production stage of `libs/docker/symfony`) and
  `ghcr.io/lychen-lab/lychen/myko-app:<tag>` (Caddy serving `dist/`, `libs/docker/frontend`). Both
  serve the commit they were built from at `/version.txt`, which the staging pipeline polls to check
  that a deploy is live.
- **`projects/myko/api/compose.yml`**, as Tera's: `api` (FrankenPHP; its entrypoint runs the
  migrations), `worker` and `outbox-relay` (lychen/event-bus), `database` (PostgreSQL 18) and
  `redis`, on the image `${IMAGES_PREFIX}myko-api:${IMAGE_TAG}`. `compose.override.yml` is the local
  stack only: Dokploy never reads it.
- **`projects/myko/app/compose.yml`**, as Tera's: one `app` service on
  `…/myko-app:${IMAGE_TAG:-latest}`, its variables read from the compose's `.env`.
- **The variables**, in the tables above. None is needed to build or test: without Zitadel the app
  runs and its sign-in screen says that sign-in is not configured.

### To create, in this order

1. **Zitadel**, in the Lychen project (its resource id is `ZITADEL_PROJECT_RESOURCE_ID`):
   - **The app's application**: type "User Agent", authentication PKCE. Redirect URIs, which follow
     `libs/vue/zitadel` (`@zitadel/vue`, `vue-oidc-client`): `<app origin>/auth/signinwin/zitadel`,
     `<app origin>/auth/signinsilent/zitadel` and `<app origin>/auth/signinpop/zitadel`.
     Post-logout URIs: `<app origin>/` and `<app origin>/auth/signoutpop/zitadel`. One set for
     `https://localhost:5820` and one per deployed origin
     (`https://staging.myko.lychen.org`). Its client id is the app's `ZITADEL_CLIENT_ID`.
   - **The API's application**: type "API", authentication "Basic". Its client id and secret are
     the API's `ZITADEL_CLIENT_ID` and `ZITADEL_CLIENT_SECRET`: the API introspects every token with
     them.
   - **A machine user**, Org Owner, with a personal access token: the API's `ZITADEL_MTOM_PAT`.
   - **Scopes**: nothing to configure. The app asks for
     `openid profile email offline_access urn:zitadel:iam:org:project:id:<project resource id>:aud urn:zitadel:iam:org:projects:roles`
     (`@zitadel/vue`), the API introspects with `openid email profile` and the project roles
     (`lychen/zitadel`). The application's tokens must carry the project's audience, which the
     `:aud` scope asks for.
   - **Roles**: none. Myko v0 only needs a signed-in user; every person sees only their own data.
2. **RabbitMQ**, on the deployed central broker (`common-rabbitmq`): add `myko` to its
   `RABBITMQ_SERVICES` and set `RABBITMQ_MYKO_PASSWORD` (`docs/deployment.md`, "Central RabbitMQ"):
   that creates the `myko` user and the `myko.events` queue.
3. **Dokploy**, two Compose services, as Tera's:

   | Service    | Compose file                    | Domain (a suggestion)                     | Environment                                                                                                                                                          |
   | ---------- | ------------------------------- | ----------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
   | `myko-api` | `projects/myko/api/compose.yml` | `staging.api.myko.lychen.org` → `api`, 80 | `IMAGES_PREFIX`, `SERVER_NAME`, `TRUSTED_HOSTS`, `POSTGRES_USER`, `POSTGRES_PASSWORD`, `MESSENGER_TRANSPORT_DSN`, and the API's Symfony variables of the first table |
   | `myko-app` | `projects/myko/app/compose.yml` | `staging.myko.lychen.org` → `app`, 80     | `APP_ID`, `MYKO_API_HOST`, `ZITADEL_ISSUER`, `ZITADEL_CLIENT_ID`, `ZITADEL_PROJECT_RESOURCE_ID`                                                                      |

   Secrets among them: `APP_SECRET`, `POSTGRES_PASSWORD`, the broker password in
   `MESSENGER_TRANSPORT_DSN`, `ZITADEL_CLIENT_SECRET`, `ZITADEL_MTOM_PAT`. The API's
   `CORS_ALLOW_ORIGIN` must match the app's domain, and the app's `MYKO_API_HOST` the API's.

   The API's `compose.yml` is Tera's as is: it hands the containers only `DATABASE_URL`,
   `MESSENGER_TRANSPORT_DSN`, `REDIS_URL`, `SERVER_NAME` and `TRUSTED_*`. The other Symfony
   variables (`APP_SECRET`, `CORS_ALLOW_ORIGIN`, `ZITADEL_*`…) reach the API however they reach
   Tera's on Dokploy; should they not, M35 adds them to the compose's `api-environment`.

4. **GitHub**, in the `staging` environment: the composes' ids as the secrets `MYKO_API_DOKPLOY_ID`
   and `MYKO_APP_DOKPLOY_ID`, and the addresses as the variables `MYKO_API_URL` and `MYKO_APP_URL`,
   which the pipeline's version check reads (not the app container's `MYKO_APP_URL`). See
   `docs/deployment.md`.
5. **Hand over** the two compose ids and the hosts chosen: M35 then adds the `dokploy` tag (and
   `version` for the releases) and checks the first deploy.

Before printing labels for good, set the app container's `MYKO_APP_URL` to the production origin: a
QR code never changes once printed ("Origin of the QR codes").
