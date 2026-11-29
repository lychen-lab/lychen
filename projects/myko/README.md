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
deployment. None of them is needed by the tests (`.env.test`, `actingAs()`).

| Variable                                     | What for                                                                                                                                                                             |
| -------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| `APP_ENV`, `APP_SECRET`                      | Symfony environment and secret.                                                                                                                                                      |
| `DATABASE_URL`                               | PostgreSQL. Set by `compose.yml` for the local stack.                                                                                                                                |
| `REDIS_URL`                                  | Cache. Set by `compose.yml`.                                                                                                                                                         |
| `MESSENGER_TRANSPORT_DSN`                    | Central RabbitMQ (`projects/common/rabbitmq`), as the `myko` user: queue `myko.events`, routing keys `myko.*`. Defaults to `amqp://myko:myko@rabbitmq:5672/lychen` in `compose.yml`. |
| `CORS_ALLOW_ORIGIN`                          | Origins allowed to call the API (the Myko app).                                                                                                                                      |
| `MAILER_DSN`                                 | Outgoing mail (mailpit locally).                                                                                                                                                     |
| `SENTRY_DSN`                                 | Error reporting, production only.                                                                                                                                                    |
| `ZITADEL_DOMAIN`                             | Zitadel instance that issues the users' tokens.                                                                                                                                      |
| `ZITADEL_CLIENT_ID`, `ZITADEL_CLIENT_SECRET` | The API's Zitadel application (token introspection).                                                                                                                                 |
| `ZITADEL_MTOM_PAT`                           | Personal access token of the machine user (Org Owner) that reads Zitadel users and, in dev, creates the shared test accounts (`TestAccountFixtures`, skipped when empty).            |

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

| Variable (container)          | In the app                         | What it is for                                                                                 |
| ----------------------------- | ---------------------------------- | ---------------------------------------------------------------------------------------------- |
| `APP_ID`                      | `VITE_APP_ID`                      | The application's id in the Lychen ecosystem.                                                  |
| `MYKO_API_HOST`               | `VITE_MYKO_API_HOST`               | Base URL of the Myko API (`projects/myko/api`), e.g. `https://localhost:8082`. Not called yet. |
| `MYKO_APP_URL`                | `VITE_MYKO_APP_URL`                | Origin of the QR codes' address. Required in production. See below.                            |
| `ZITADEL_ISSUER`              | `VITE_ZITADEL_ISSUER`              | URL of the Zitadel instance (OIDC issuer).                                                     |
| `ZITADEL_CLIENT_ID`           | `VITE_ZITADEL_CLIENT_ID`           | Client id of Myko's Zitadel application (PKCE, user agent).                                    |
| `ZITADEL_PROJECT_RESOURCE_ID` | `VITE_ZITADEL_PROJECT_RESOURCE_ID` | Resource id of the Zitadel project holding that application (audience and roles).              |
| —                             | `VITE_MYKO_FAKE_AUTH`              | Development only: `true` replaces Zitadel with a fake login. See below.                        |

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

### Zitadel application (to create)

A "User Agent" application with PKCE in the Lychen Zitadel project, whose redirect URIs follow
`libs/vue/zitadel` (`@zitadel/vue`, `vue-oidc-client`): redirect URIs
`<app origin>/auth/signinwin/zitadel`, `<app origin>/auth/signinsilent/zitadel` and
`<app origin>/auth/signinpop/zitadel`; post-logout URIs `<app origin>/` and
`<app origin>/auth/signoutpop/zitadel`; for `https://localhost:5820` and each deployed origin. Its client id and the project's resource id go in the variables above.

### Deploying the app to staging

Myko is not deployed yet: `myko-app` has no `dokploy` tag and no Dokploy id (M35 adds them once the
values below exist). Everything else is in place, so that Nathan's answer only fills in values.

**Ready in the repository**

- The image: `moon myko-app:docker-build` (and `docker-push`) builds the app and serves `dist/` with
  Caddy, from the Dockerfile every frontend shares (`libs/docker/frontend`, tag `docker`). It is pushed
  as `ghcr.io/lychen-lab/lychen/myko-app:<tag>` and serves the commit it was built from at
  `/version.txt`, which the staging pipeline polls to check that a deploy is live.
- `projects/myko/app/compose.yml`: one `app` service, `image: …/myko-app:${IMAGE_TAG:-latest}`, its
  variables read from the compose's environment, as Tera's. The pipeline pins `IMAGE_TAG` to the commit.
- The runtime variables, in the table above. None is needed to build or test; without them the app
  runs and the sign-in screen says that sign-in is not configured.

**To create, in this order**

1. **Zitadel**: the application described above, for the staging origin. Keep its client id and the
   project's resource id.
2. **Dokploy**: a Compose service on `projects/myko/app/compose.yml`, as the other frontends, with
   the domain pointed at the container's port 80 (a suggestion, any host works:
   `staging.myko.lychen.org`). Its environment gets the variables of the table above:

   | Variable                      | Staging value                                                                                   |
   | ----------------------------- | ----------------------------------------------------------------------------------------------- |
   | `APP_ID`                      | `myko-app` (only hides the app from the ecosystem menu, which Myko has none of yet)             |
   | `MYKO_API_HOST`               | the staging API's URL (a suggestion: `https://staging.api.myko.lychen.org`)                     |
   | `MYKO_APP_URL`                | unset on staging (no origin for the QR codes there); production only ("Origin of the QR codes") |
   | `ZITADEL_ISSUER`              | the Zitadel instance's URL                                                                      |
   | `ZITADEL_CLIENT_ID`           | step 1                                                                                          |
   | `ZITADEL_PROJECT_RESOURCE_ID` | step 1                                                                                          |

3. **GitHub**, in the `staging` environment: the compose's id as the secret `MYKO_APP_DOKPLOY_ID`,
   and the app's address as the variable `MYKO_APP_URL` (the pipeline's version check reads it; it is
   not the container's variable of the same name). See `docs/deployment.md`.
4. **Hand the three values over** (client id, resource id, Dokploy compose id) and the host chosen:
   M35 then adds the `dokploy` tag and wires the rest.

Before printing labels for good, set the container's `MYKO_APP_URL` to the production origin: a QR
code never changes once printed.

### Icons

The PWA icons live in `libs/assets/myko/content/icons` (`myko.svg` and what
`moon myko-app:generate-pwa-assets` makes from it); `assets-sync` links that folder to the app's
`public/icons`.

Myko is not deployed yet (M33): no `dokploy` tag, no Dokploy ids.
