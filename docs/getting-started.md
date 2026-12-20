# Getting started

From a fresh clone to a product running on your machine, in this order. It works the same way for
each of them: `<domain>` below is `tera`, `espace`, `myko`, `flora` or `funga` (the last two an API
alone), and `<api>` the moon id of its API (`tera-api`). [The registry of local
ports](#local-ports) is at the end.

To work on a website, on the component workshop or on a library, the [installation](#1-install) is
enough: see [Without an API](#without-an-api).

## 1. Install

- **[proto](https://moonrepo.dev/docs/proto/install)**, which installs the versions of moon, Node,
  Yarn and npm that `.prototools` pins. Put its shims first in your `PATH`
  (`export PATH="$HOME/.proto/shims:$HOME/.proto/bin:$PATH"`), then open a new terminal and check
  `proto --version`.
- **[Docker](https://docs.docker.com/get-started/get-docker/) with Compose 2.24.4 or later** (Docker
  Desktop has it). The APIs, their databases and the shared services only run in containers: PHP is
  never installed on the host.

Then, from the repository's root:

```bash
proto install    # moon, Node, Yarn and npm
yarn install     # every workspace, from yarn.lock
```

A moon task is always written `moon run <project>:<task>`, from anywhere in the repository
([the tasks every project has](conventions/tasks.md)). Every project, with its moon id, is in
[projects.md](projects.md).

## 2. Local hosts

Each API answers on its own host name only, not on `localhost`. Add every one to `/etc/hosts`:

```
127.0.0.1 api.tera.lychen.local api.espace.lychen.local api.flora.lychen.local api.myko.lychen.local api.funga.lychen.local
127.0.0.1 app.tera.lychen.local app.espace.lychen.local app.myko.lychen.local
```

The second line is optional: the apps also answer on `localhost`, the address their sign-in comes
back to. Tera's end-to-end tests open `app.tera.lychen.local`, which
[both sides must then accept](#3-zitadel-values).

## 3. Zitadel values

Most of what is set by hand is for the sign-in, which goes through one Zitadel instance shared by
every developer ([`projects/zitadel`](../projects/zitadel/README.md)): none runs locally. Ask a
maintainer for access to its console. The Zitadel values below are there, in the Lychen project,
which holds one "API" application per API and one "User Agent" application per app (Funga's is still
[to create](adding-an-api.md#3-sign-in)). No secret is ever committed: the files below are
git-ignored, and the committed `.env` only names the variables.

**The API**, in `projects/<domain>/api/.env.local`. The other variables that its `.env` names either
have a local default, in its `compose.yml` (database, Redis, RabbitMQ, Mercure) or its image
(`APP_ENV`), or can stay empty locally: `APP_SECRET`, `SENTRY_DSN`, Tera's `AWS_S3_*` and
`STRIPE_SECRET_KEY`, and the ones nothing reads, Flora's `JWT_*` and the `ZITADEL_PROJECT_ID` of
Espace and Flora.

| Variable                                     | Value                                                                                                  |
| -------------------------------------------- | ------------------------------------------------------------------------------------------------------ |
| `ZITADEL_DOMAIN`                             | The address of the Zitadel instance, without a trailing slash                                          |
| `ZITADEL_CLIENT_ID`, `ZITADEL_CLIENT_SECRET` | The API's application                                                                                  |
| `ZITADEL_MTOM_PAT`                           | The personal access token of the machine user that creates the [test accounts](#6-load-the-fixtures)   |
| `ZITADEL_PROJECT_ID`                         | Tera only: the resource id of the Lychen project, for the roles its fixtures grant                     |
| `CORS_ALLOW_ORIGIN`                          | The app's origin, as a regular expression: `^https://localhost:5800$` for Tera ([ports](#local-ports)) |
| `FLORA_API_URL`                              | Tera only: `http://flora-api` ([a limit](#known-limits))                                               |
| `JWT_ALGORITHM`                              | Tera only: `HS256`                                                                                     |
| `JWT_SECRET`                                 | Tera only: a random string of 32 bytes or more, which signs its API keys (`openssl rand -hex 32`)      |
| `MAILER_DSN`                                 | `smtp://mailpit:1025`, to read the mails it sends at <http://localhost:8025>                           |

**The app**, in `projects/<domain>/app/.env.local` (`.env.development.local` for Myko, whose
committed `.env.development` already gives the API's address):

| Variable                           | Value                                                                        |
| ---------------------------------- | ---------------------------------------------------------------------------- |
| `VITE_<DOMAIN>_API_URL`            | The API's address with its HTTPS port: `https://api.tera.lychen.local:31443` |
| `VITE_ZITADEL_ISSUER`              | As `ZITADEL_DOMAIN`                                                          |
| `VITE_ZITADEL_CLIENT_ID`           | The app's application, whose redirect URIs list the app's local origin       |
| `VITE_ZITADEL_PROJECT_RESOURCE_ID` | The resource id of the Lychen project                                        |
| `VITE_APP_ID`                      | The app's moon id: `tera-app`                                                |

When Zitadel refuses a redirect URI, the app's application does not list it:
[Myko's README](../projects/myko/README.md#to-create-in-this-order) gives every one it needs, here
with `https://localhost:<port>` as the origin.

**Tera's end-to-end tests** open the app at `https://app.tera.lychen.local:5800`, not `localhost`.
To run them, make the API accept both origins, in its `.env.local`:

```ini
CORS_ALLOW_ORIGIN=^https://(localhost|app\.tera\.lychen\.local):5800$
```

and add the same URIs with that second origin to the app's application in Zitadel, as the sign-in
comes back to the address the app was opened at.

## 4. Start the API

```bash
moon run tera-api:dev     # up, and the shared services it needs
moon run tera-api:down    # stop it, its data stays in its volumes
```

`dev` starts, in the background:

- the API's own stack: the API, its PostgreSQL and its Redis, plus the two processes of the event
  bus (`worker`, `outbox-relay`) for an API that is on it (all but Espace);
- the services every API shares ([`projects/common`](../projects/common/README.md)), each once for
  all: RabbitMQ (`common-rabbitmq`), the Mercure hub (`common-mercure`) and Mailpit
  (`common-mailpit`, which catches every mail), on the Docker network `lychen-network`
  (`common-network`). `moon run common-mailpit:up`, or any other, starts one alone.

The first run takes several minutes: it builds the API's image, then the container installs its
Composer packages, runs the migrations and warms up the cache before it answers. Follow it with
`docker compose -p tera-api logs -f api`. The sources are mounted: a change to the PHP code is live,
except in the event bus processes (`docker compose -p tera-api restart worker outbox-relay`).

A database volume created before PostgreSQL 18 stops the database from starting:
`moon run <api>:db-upgrade` upgrades it ([deployment.md](deployment.md)).

## 5. Trust its certificate

The API answers over HTTPS, at `https://api.<domain>.lychen.local:<HTTPS port>`, with a certificate
from a local authority that its Caddy creates. The app's requests fail until the browser accepts it,
in either way:

- open `https://api.tera.lychen.local:31443/api/docs` once and accept the certificate, in each
  browser;
- or trust the authority itself, once per API, as long as its volume lives:

  ```bash
  docker compose -p tera-api cp api:/data/caddy/pki/authorities/local/root.crt /tmp/tera-api.crt
  # macOS
  sudo security add-trusted-cert -d -r trustRoot -k /Library/Keychains/System.keychain /tmp/tera-api.crt
  # Debian and Ubuntu
  sudo cp /tmp/tera-api.crt /usr/local/share/ca-certificates/ && sudo update-ca-certificates
  ```

  A browser that keeps its own list of authorities (Chrome and Firefox on Linux) still needs the
  first way.

Always use the HTTPS port: the HTTP one redirects to the host name without any port.

## 6. Load the fixtures

```bash
moon run tera-api:load-fixtures    # empties the API's database first
```

They belong to test accounts shared by every API, created on Zitadel the first time
(`person-1@fake.lychen.org` and others, with the password `TestAccounts::PASSWORD`:
`libs/php/zitadel/src/Fixtures/TestAccounts.php`): sign in with one of them. Tera's and Espace's
fixtures need `ZITADEL_DOMAIN` and `ZITADEL_MTOM_PAT`; Flora's, Myko's and Funga's skip the accounts
without them. Tera's also need `ZITADEL_PROJECT_ID`, and `JWT_ALGORITHM` and `JWT_SECRET` to sign the API
keys they create and print: without these two they stop at `PersonApiKeyFixtures`
(`Algorithm not supported`, or `Provided key is too short`). Myko's demo data is loaded apart
([its README](../projects/myko/README.md#running-it-locally-with-the-demo-data)).

## 7. Start the app

```bash
moon run tera-app:dev    # https://localhost:5800
```

The dev server makes its own certificate with mkcert, which the first run downloads and whose
authority it adds to your system's: your password may be asked for.

## Without an API

- **A website**: `moon run website:dev`, `tera-website:dev`, `espace-website:dev` or
  `robust-website:dev`, with nothing to configure.
- **The component workshop**: `moon run storybook:dev`.
- **Myko's app**, signed in as a fake user and with no data:
  `VITE_MYKO_FAKE_AUTH=true moon run myko-app:dev`.
- **Myko's end-to-end tests**, which answer the API themselves: `moon run myko-tests-e2e:test-e2e`
  ([Testing](conventions/testing.md)).

## Known limits

- What Tera reads from Flora (the plants, through `FLORA_API_URL`) does not work locally: the stacks
  give flora-api no name that Tera's container resolves.

## Local ports

The one registry of the ports that the local stacks and dev servers take on the host. Give a new
project ports that are not in it, and add them here in the same PR.

**APIs** (`projects/<domain>/api/compose.override.yml`). `HTTP_PORT`, `HTTPS_PORT` and `HTTP3_PORT`
change an API's first three, for one run (`HTTPS_PORT=31444 moon run tera-api:dev`). Redis is not
published: `docker compose -p <api> exec redis redis-cli`.

| Project      | Host                      | HTTP | HTTPS | HTTP/3 (UDP) | PostgreSQL |
| ------------ | ------------------------- | ---- | ----- | ------------ | ---------- |
| `flora-api`  | `api.flora.lychen.local`  | 8080 | 30443 | 40443        | 21432      |
| `tera-api`   | `api.tera.lychen.local`   | 8081 | 31443 | 41443        | 22432      |
| `myko-api`   | `api.myko.lychen.local`   | 8082 | 32443 | 42443        | 23432      |
| `funga-api`  | `api.funga.lychen.local`  | 8083 | 33443 | 43443        | 24432      |
| `espace-api` | `api.espace.lychen.local` | 8089 | 19443 | 29443        | 19432      |

`espace-api` also runs MinIO, the proposals' photo storage: its S3 API on 19900, which the
browser reaches through the signed URLs, and its console on 19901. It also runs Temporal's
development server, whose web UI is on 19233.

**Frontends** (their `vite.config.ts`), over HTTPS but for the last two:

| Project                       | Port |
| ----------------------------- | ---- |
| `website`                     | 5140 |
| `tera-website`                | 5142 |
| `robust-website`              | 5143 |
| `espace-website`              | 5145 |
| `tera-app`                    | 5800 |
| `espace-app`                  | 5810 |
| `myko-app`                    | 5820 |
| `myko-tests-e2e` (`myko-app`) | 5821 |
| `storybook`                   | 6006 |

**Shared services and tools** (their compose files), each port with the variable that changes it:

| Project               | Port  | What                         | Variable                   |
| --------------------- | ----- | ---------------------------- | -------------------------- |
| `common-mailpit`      | 8025  | The mails caught (web UI)    | `MAILPIT_UI_PORT`          |
| `common-mercure`      | 8800  | The Mercure hub              | `MERCURE_PORT`             |
| `common-rabbitmq`     | 5672  | AMQP                         | `RABBITMQ_AMQP_PORT`       |
| `common-rabbitmq`     | 15672 | The management UI            | `RABBITMQ_MANAGEMENT_PORT` |
| `common-mco`          | 4005  | Databasus (backups)          | `MCO_DATABASUS_PORT`       |
| `common-mco`          | 8090  | pgwatch                      | `MCO_PGWATCH_PORT`         |
| `common-mco`          | 8888  | PoWA (query statistics)      | `MCO_POWA_PORT`            |
| `common-mco`          | 13000 | Grafana                      | `MCO_GRAFANA_PORT`         |
| `flora-api:load-test` | 8480  | The load balancer under load | `LOAD_PORT`                |
| `flora-api:load-test` | 5665  | k6's live dashboard          | —                          |
