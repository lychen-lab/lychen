# Deployments & rollback

Applications deploy via **Dokploy**, using **build-once / promote-many**: an
image is built once per commit and the *same* image is promoted across
environments — never rebuilt.

- **Staging** deploys **continuously**: every push to `main` builds the affected
  apps and redeploys them to staging, pinned to that commit's SHA.
- **Production** deploys per **release, when you decide**: cutting a release
  re-tags the images with the version, and a manual workflow pins production to
  that version.

## How image tags work

- **Deploy | Staging** builds each affected app and pushes it to GHCR
  tagged with both the **commit SHA** and `latest`. Frontends (`tag-docker`) and
  APIs (`tag-symfony`) now share a **single namespace**:
  `ghcr.io/lychen-lab/lychen/<project>:<sha>`. Because the path is uniform across
  layers, the release-versioning task `image-promote` is defined once on a
  dedicated `version` tag
  ([`.moon/tasks/tag-version.yml`](../.moon/tasks/tag-version.yml)) — independent
  of the `dokploy` deploy logic — instead of being duplicated per layer.
- A deploy pins each Dokploy compose to a specific tag by setting the `IMAGE_TAG`
  variable on the compose (see
  [`.moon/scripts/dokploy-compose-deploy.sh`](../.moon/scripts/dokploy-compose-deploy.sh)),
  so `compose.yml`'s `image: …:${IMAGE_TAG:-latest}` resolves to an **immutable**
  image — staging pins a SHA, production pins a release version.

A deploy is therefore always a specific, reproducible build — never a moving
`:latest`.

Projects in the automated pipeline (tagged `dokploy`): `website`, `espace-app`,
`espace-website`, `tera-api`, `espace-api`, `flora-api`, `common-rabbitmq`,
`common-mercure`, `zitadel`.

`common-rabbitmq`, `common-mercure` and `zitadel` are the odd ones out: they run
upstream images rather than ones we build, so they are absent from the build
matrix of **Deploy | Staging** (it selects on the `docker-push` task) and from the
release `image-promote` step (tag `version`). They are deployed like the rest —
the `IMAGE_TAG` a deploy pins is simply ignored by their composes, which pin
`RABBITMQ_VERSION`, `MERCURE_VERSION` and `ZITADEL_VERSION` instead. See
[Central RabbitMQ](#central-rabbitmq) and [Central Mercure hub](#central-mercure-hub)
below, and [`projects/zitadel/README.md`](../projects/zitadel/README.md).
[`projects/common/README.md`](../projects/common/README.md) lists which shared
services are deployed and which only run locally.

**Not deployed**: the applications (`layer: application`) without the `dokploy`
tag. Each one's `moon.yml` says why, and what shipping it takes:

| Project                          | Why                                                                                                                                                                                                         |
| -------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `tera-app`                       | Parked since the pipeline became build-once (#94).                                                                                                                                                          |
| `tera-website`, `robust-website` | Parked since the pipeline became build-once (#94).                                                                                                                                                          |
| `storybook`                      | A local component workshop (`moon run storybook:dev`), not meant to be served.                                                                                                                              |
| `myko-api`, `myko-app`           | Not yet: M35 deploys them ([projects/myko/README.md](../projects/myko/README.md), "Deploying to staging").                                                                                                  |
| `funga-api`                      | Not yet: a first version, which no app or API reads ([adding-an-api.md](adding-an-api.md#8-deploy-it), "Deploy it").                                                                                        |

## Staging (continuous)

Every push to `main` that touches `libs/**`, `projects/**` or `yarn.lock` runs
[**Deploy | Staging**](../.github/workflows/deploy.yml), which builds the
affected images and deploys the affected projects to the `staging` environment,
pinned to the commit SHA. Building and deploying live in **one** workflow so that
a failed build turns the run red. They used to be two workflows chained by
`workflow_run`, and a timed-out build — reported as *cancelled*, neither success
nor failure — silently deployed nothing.

1. **Gather affected projects** — the projects changed since the last commit this
   workflow **fully delivered** (its last successful run), not since the previous
   commit. A run that failed, timed out or was queued behind another one never
   drops a change: the next run rebuilds and redeploys it. A frontend also counts
   as changed when an input of its `build` outside its directory does: a bump in
   the Yarn catalog changes `.yarnrc.yml` and `yarn.lock` only, and redeploys every
   deployed frontend. The other such inputs (`tsconfig.options.json`,
   `.moon/toolchains.yml`, the `.moon/tasks` files that define the `build`) start no
   run by themselves, but the next run redeploys the frontends they reach. With the
   changed projects come those that depend on one, recursively, except through
   dependencies on another project's tasks that all have `runInCI: false`: moon
   counts an API's local `dev` and `mco-up`, which start mailpit, the MCO stack, the
   shared services and their network through their `up`, as dependencies of the API,
   but a change to these rebuilds and redeploys no API
   ([`ci-affected.jq`](../.github/actions/moon-affected-projects-list/ci-affected.jq)).
2. **Build & push image** — one job per affected project with a `docker-push`
   task. It fails after 45 minutes instead of running into GitHub's 6-hour limit,
   which cancels a job rather than failing it. It is the only job that pushes an
   image: `docker-buildx.sh` pushes only under its `IMAGE_PUSH=true`, so the QG,
   whose `moon ci` also runs docker-push after a frontend's build, pushes nothing.
3. **Deploy to staging** — one job per affected `dokploy` project. It runs even
   when some builds failed, so the projects that built still ship, but each one
   first checks that its `:<sha>` image exists: a project whose build failed keeps
   its current staging version instead of being pinned to a tag that was never
   pushed.
4. **Verify the new version is live** — Dokploy only *queues* a deploy, so the
   deploy call succeeding proves nothing: a failed pull or a crashing container
   leaves the old version running. Every image we build serves the commit it was
   built from at `/version.txt` (the `GIT_SHA` build arg); the job polls it for up
   to 10 minutes and fails if the deployed commit never answers.

**Configure the check per project:** add a `<PROJECT>_URL` *variable* (not a
secret) to the `staging` (and `production`) GitHub Environment, named like the
`<PROJECT>_DOKPLOY_ID` secrets — e.g. `ESPACE_APP_URL=https://<espace-app staging host>`,
`TERA_API_URL=https://staging.api.tera.lychen.org`. A project without one is
deployed but not verified, and the run says so with a warning. Both workflows run
the same check, [`.moon/scripts/deploy-verify-live.sh`](../.moon/scripts/deploy-verify-live.sh).

**Give a project its compose id:** a `<PROJECT>_DOKPLOY_ID` secret in the `staging`
(and `production`) GitHub Environment, its moon id in upper case with `_` for `-`
(`ESPACE_APP_DOKPLOY_ID`), **and** the same name in the `env` of the deploy step of
[deploy.yml](../.github/workflows/deploy.yml) and of the compose id step of
[deploy-prod.yml](../.github/workflows/deploy-prod.yml). A project missing from
either fails its deploy job. The workflows name every secret they read, never
`toJSON(secrets)` or `secrets[<expression>]`: these make GitHub send the runner
every secret of the repository and the environment, and it blocks such a workflow
as possibly malicious until someone approves the run (every run of
**Deploy | Staging** waited from 12 November to 11 December 2026).

The `deploy-tags` workspace check
([`tools/workspace-checks/checks/deploy-tags.mjs`](../tools/workspace-checks/checks/deploy-tags.mjs),
run by `moon run workspace-checks:lint` and by the QG's Lint job) fails when a
`dokploy` project's secret is missing from either workflow, when a workflow names
one for a project without the tag, when a `docker` + `dokploy` project lacks the
`version` tag, when a `version` project does not build an image (`docker`), or
when an image's project does not depend on the shared Dockerfile and Caddyfile it
is built from (`docker-symfony`, `caddy-pwa`…; a project with its own Dockerfile
needs them only if it copies from them). The `deploy-deps` check
([`deploy-deps.mjs`](../tools/workspace-checks/checks/deploy-deps.mjs)) follows the
dependencies of each `docker` or `dokploy` project that CI counts, directly or
through libraries and configuration projects, and fails on any other project they
reach, unless only through tasks with `runInCI: false` (as the local compose `up`):
a change to that local service, test suite or application would rebuild and
redeploy the project. It exempts one edge on purpose: an SDK's `generate-api` on
its API's `export-openapi`, which runs in CI, so a change to an API still rebuilds
and redeploys the projects that use its SDK (a known gap).

Runs never cancel each other, since a deploy may be mid-flight: a newer push
waits, and as it computes its affected projects from the last delivered commit,
it covers every commit it supersedes. The flip side: while a run stays red, every
following run rebuilds and redeploys everything changed since the last green one.
Fix the red run rather than living with it.

**API image build cache.** API images are multi-arch (`linux/amd64` and
`linux/arm64`, the latter built under QEMU) and compile PHP extensions in their
base stage. Their layer cache is exported to its own registry tag,
`ghcr.io/lychen-lab/lychen/<api>:buildcache` (`mode=max`, every stage), so the
extensions are only recompiled when the base stage changes — about 25 minutes per
API from a cold cache. Keep heavy extensions out of the base stage until an API
actually needs them: grpc + protobuf, compiled under QEMU, pushed every API build
past the 6-hour limit from June to October 2026. They stay out of every production
image: espace-api, whose Temporal worker needed them, has its own Dockerfile, with
grpc in its dev and test images only, which are built for the runner's own platform
(docs/espace/architecture.md).

## Releases & production (on demand)

Production is a **two-step**, release-gated flow.

### 1. Cut the release

Merge the rolling **release-please** PR. This bumps the version, tags `vX.Y.Z`,
creates the GitHub Release, and runs the `promote-images` job in
[`release.yml`](../.github/workflows/release.yml): it re-tags the current `:latest`
image of **every** `version`-tagged project (the `dokploy` projects that build an
image) as `:vX.Y.Z` (and `:stable`), copying the multi-arch manifest
registry-side — **no rebuild, no layer transfer**.

`:latest` is the last image that *built*, so it only matches the release when
`main` was fully delivered. `promote-images` therefore first waits for the last
**Deploy | Staging** run on `main` and fails if that run did not succeed. Fix the
delivery, then re-run the job.

Every `version` project gets the version tag, even one unchanged since the last
release: its `:vX.Y.Z` simply points at the same image (same digest) as the
previous version. That keeps the version namespace coherent — `vX.Y.Z` is
deployable for the whole set.

### 2. Deploy to production, when you decide

Run the [**Deploy | Production**](../.github/workflows/deploy-prod.yml) workflow
(`workflow_dispatch`):

- Leave `version` **blank** to deploy the latest release tag, or
- set it to a specific `vX.Y.Z`.

It pins every production compose to that version and redeploys. Cut a release,
let it bake on staging, and ship it to production whenever you choose.

**Each image is checked, as on staging.** Before anything changes, a project that
builds an image must have its `:vX.Y.Z`: otherwise its job fails and that project
keeps its current production version (pinned to a missing tag, only Dokploy's
queued pull would have failed, with the run green). The other projects still
deploy, so that a rollback to a release older than a project rolls back the rest.
After the deploy, the job polls `/version.txt` until it serves the commit
`:vX.Y.Z` was built from — its `GIT_SHA` build arg, which BuildKit records in the
image's history; an image without one (built before `/version.txt`) deploys
unverified, with a warning. It also runs when the deploy was skipped as a no-op
(below), since production must already serve that commit. Set the `<PROJECT>_URL`
variables in the `production` environment.

**No-op deploys are skipped.** A release re-tags the image of *every* `version`
project as `:vX.Y.Z`, so a project unchanged since the previous release gets a
`:vX.Y.Z` that points at the **same digest** as what is already running — redeploying it
would just restart the container (a brief blip) for an identical image. Before
deploying each project, the workflow compares the target tag's multi-arch index
digest against the tag the project's Dokploy compose is **currently pinned to**
(read via `compose.one` — the live, deployed state, so it stays correct even if
production skipped a release) and **skips** the deploy when they match. Every
decision is logged with the digests compared — no silent skips. The check is
fail-safe: a first deploy (no current tag), an unreachable registry, or any
unresolvable digest falls through to a normal deploy. The promote step is
untouched — every `version` project still gets the `:vX.Y.Z` tag — the optimisation
lives only in the deploy. See
[`.moon/scripts/dokploy-prod-image-changed.sh`](../.moon/scripts/dokploy-prod-image-changed.sh).

> **Pin production to an explicit `vX.Y.Z`, never to the moving `:stable`/`:latest`
> alias.** That's what keeps production immutable and reproducible. `:stable` is
> only a convenience pointer to the most recent release.

The `production` GitHub Environment scopes the prod Dokploy secrets
(`<PROJECT>_DOKPLOY_ID`). Add a required reviewer there if you want a second
approval on top of who can run the workflow.

## Rollback

Roll production back by **redeploying an earlier version**. The image is already
in GHCR, so there is **no rebuild**.

- **Recommended:** run the **Deploy | Production** workflow with `version` set
  to a previous `vX.Y.Z`.
- **Via the Dokploy UI:** open the project's **Compose** service →
  **Environment**, set `IMAGE_TAG=<previous-version>` (leave `IMAGES_PREFIX` and
  the rest untouched) → **Deploy**.
- **Via the Dokploy API** (the same script the pipeline uses):

  ```bash
  export DOKPLOY_API_URL=...            # e.g. https://dokploy.example.com/api
  export DOKPLOY_API_TOKEN=...
  export DOKPLOY_COMPOSE_ID=...         # the project's compose id
  export IMAGE_TAG=<previous-version>   # a release version, or a commit SHA

  bash .moon/scripts/dokploy-compose-deploy.sh
  ```

  The script reads the compose's current env, replaces **only** `IMAGE_TAG`
  (preserving `IMAGES_PREFIX` and everything else), writes it back, and redeploys.

> `IMAGE_TAG` accepts any tag that exists in GHCR — a release version (`v0.2.0`)
> or a raw commit SHA both work. Releases cut before this pipeline change have no
> `:vX.Y.Z` image; pin those by commit SHA instead.

### API images built before the namespace unification

API images now publish under `ghcr.io/lychen-lab/lychen/<project>` like the
frontends. **API** images built *before* this change still live under the old
`ghcr.io/lychen-lab/<project>` path (without the `/lychen` segment) and are **not**
re-tagged retroactively. To roll an API back to a pre-migration build, point its
Dokploy compose `IMAGES_PREFIX` at the old namespace (`ghcr.io/lychen-lab/`) for
that one deploy, or rebuild from the target commit on `main` so a new image is
published under the unified path. Keep the old GHCR packages readable until no
production deploy references a pre-migration SHA.

## PostgreSQL 18

The APIs' `database` service runs the official `postgres:18-alpine`. Its volume
is mounted at `/var/lib/postgresql`, the layout of the 18+ images: the data lives
in `18/docker` under it.

- **Staging and production** had not been deployed with the databases when this
  changed (2026-11-12), so they start on 18 directly.
- **Fixed image major:** it is not taken from `POSTGRES_VERSION`. An older image
  on this mount point would initialise an empty database next to the existing
  data. `POSTGRES_VERSION` now only feeds Doctrine's `serverVersion`.
- **Zitadel:** its own database (`projects/zitadel`) is still on 16, and will be
  upgraded separately.

### A local volume created on 16

The 18 image refuses it and the database exits, without touching the data
(`Error: in 18+, these Docker images are configured to store database data in a
format which is compatible with "pg_ctlcluster"…`). Upgrade it once:

```bash
docker exec <api>-database-1 pg_dumpall -U userlocal > ~/<api>-pg16.sql   # optional, while still on 16
moon run espace-api:db-upgrade                                           # or flora-api, tera-api
moon run espace-api:up
```

`db-upgrade` ([`.moon/scripts/postgres-upgrade.sh`](../.moon/scripts/postgres-upgrade.sh))
stops the database, because `pg_upgrade` needs a cleanly shut down server. It
then runs [`pgautoupgrade`](https://github.com/pgautoupgrade/docker-pgautoupgrade)
once (`PGAUTO_ONESHOT`): `pg_upgrade --link`, a move to `18/docker`, a reindex.
On an empty or an already upgraded volume it does nothing.

The upgrade is one way: `--link` reuses the old files, so the dump above is the
only way back. A local test on a copy of a dev volume took 4 s, and the row counts
matched table by table.

### Next major

Bump the image tag, the `serverVersion` default and the script's `PGAUTO_TAG`
default. If an environment then holds data, run its upgrade **inside the
`database` service**, by giving it the `pgautoupgrade` image for one deploy:
Compose stops the old server before it starts the new container. Never use a
separate one-shot service. Compose would start it first, next to the running old
server on the same volume.

## Central RabbitMQ

Every API shares **one** broker ([`projects/common/rabbitmq`](../projects/common/rabbitmq/)),
as with `common/mailpit`, and a single vhost on it.
The topology is an event bus: one durable **topic exchange** every service
publishes to, and **one queue per service** bound to the routing keys it cares
about.

```
exchange lychen.events (topic, durable)          <- every service publishes here
  |-- tera.internal.#          --> queue tera.events   (quorum, DLX)
  |-- flora.seed_lot.given.v1  --> queue tera.events   (a subscription)
  |-- espace.internal.#        --> queue espace.events (quorum, DLX)
  |-- ...                          one queue per service

exchange lychen.events.dlx (topic, durable)      <- definitive failures
  |-- tera.events.dlq --> queue tera.events.dlq  (quorum)
  |-- ...                  one .dlq per service

exchange lychen.events.delays (direct, durable)  <- Symfony Messenger retries
```

Routing keys read `<domain>.<aggregate>.<action>.v<n>`, e.g.
`flora.seed_lot.given.v1`. A service's queue receives its own background work
(`<service>.internal.#`) and the events listed for it in
[`subscriptions.conf`](../projects/common/rabbitmq/subscriptions.conf), never its
own events. To have it consume another domain's events, add a line there.

There are no per-API vhosts any more. Isolation comes from per-service users
instead:

- each service reads **only its own** `<service>.events` and `<service>.events.dlq`;
- a **topic permission** confines it to publishing under its own `<service>.`
  routing-key namespace, so one service cannot forge another's events;
- it may declare **nothing durable** — the APIs run with `auto_setup: false` and
  the only queues they create are the short-lived `<service>.events.delay.*` ones
  Messenger names on the fly for retry backoff. A side effect worth knowing:
  `messenger:stats` is refused, because it redeclares the queue to count it. Read
  queue depths from the management UI instead.

A message that exhausts Messenger's retries is rejected and RabbitMQ dead-letters
it to `<service>.events.dlq`, carrying an `x-death` trail with the queue and
routing key it came from. The `failed` transport keeps its own copy in Postgres —
that is the one `messenger:failed:show` and `messenger:failed:retry` read, and the
only one holding the exception.

Users, vhosts and permissions cannot be expressed with `RABBITMQ_DEFAULT_USER`
and friends (those seed a single vhost, and the node skips them entirely once it
has definitions to import). The whole topology is instead rendered into a
definitions file at boot by
[`entrypoint.sh`](../projects/common/rabbitmq/entrypoint.sh), from these
variables:

| Variable | Default | Purpose |
| --- | --- | --- |
| `RABBITMQ_SERVICES` | `tera espace flora myko funga` | Space-separated services to provision. Each gets a user, a queue, a dead-letter queue and its bindings. |
| `RABBITMQ_<SERVICE>_PASSWORD` | the service name | Password for that service's user, e.g. `RABBITMQ_TERA_PASSWORD`. |
| `RABBITMQ_<SERVICE>_BINDING_KEYS` | none | Space-separated routing keys its queue also receives, for a binding specific to one environment. Subscriptions common to every environment go in `subscriptions.conf`. |
| `RABBITMQ_VHOST` / `RABBITMQ_EXCHANGE` | `lychen` / `lychen.events` | Names of the shared vhost and bus. Changing either means changing `config/packages/messenger.php` in `libs/php/config`, and in every API whose own `messenger.php` does not import it. |
| `RABBITMQ_ADMIN_USER` / `RABBITMQ_ADMIN_PASSWORD` | `admin` / `admin` | Management-UI account, with access to everything. |
| `RABBITMQ_VERSION` | `4.0.4` | Image tag (`rabbitmq:<version>-management-alpine`). |

The compose hands its whole environment to the container (`env_file: .env`,
which Dokploy writes from the compose env), so any variable above set in Dokploy
reaches the entrypoint — adding a service to `RABBITMQ_SERVICES` along with its
`RABBITMQ_<SERVICE>_PASSWORD` needs no change to `compose.yml`. Locally, put
overrides in `projects/common/rabbitmq/.env`.

The defaults are **local-dev credentials**. Staging and production must override
every password in the Dokploy compose env; the broker logs
`WARNING default passwords in use for users: …` at boot while any user is still
on its default. Definitions are re-imported on each
boot and are idempotent — changing a password or a binding key there and
redeploying updates it in place, leaving queues and messages untouched. Queue
*arguments* are the exception: RabbitMQ cannot change them on an existing queue,
so changing one means deleting that queue before the new definition applies.

Definitions are only ever added to, never subtracted: a broker that already ran
the previous per-API topology keeps its `tera` / `espace` / `flora` vhosts after
this change, alongside the new `lychen` one. They hold nothing (no API dispatched
a message), so delete them from the management UI — or, locally, drop the volume
with `docker compose -p common-rabbitmq down -v` before `moon run common-rabbitmq:up`.

**To deploy it, first (outside this repo):**

1. Create the Compose service in Dokploy from `projects/common/rabbitmq`, and set
   the passwords above in its env.
2. Add its compose id as the `COMMON_RABBITMQ_DOKPLOY_ID` secret in the `staging`
   and `production` GitHub Environments — the deploy workflows already name it (see
   [Staging](#staging-continuous)). Without it the deploy job fails.
3. Attach the API composes to the same Docker network as the broker, and set
   `MESSENGER_TRANSPORT_DSN` on each of them (see below).

> **Until those three steps are done, deploys of `common-rabbitmq` fail and the
> APIs have no broker.** Nothing dispatches messages today (no `MessageBusInterface`
> consumer exists yet) and Messenger connects lazily, so an API still boots and
> serves traffic without a reachable broker — but the first message dispatched
> would fail.

> **Runtime config (Dokploy, outside this repo):** each API compose resolves its
> transport as `${MESSENGER_TRANSPORT_DSN:-amqp://<project>:<project>@rabbitmq:5672/lychen}`.
> That default is the dev topology (service name `rabbitmq` on `lychen-network`);
> staging and production must set `MESSENGER_TRANSPORT_DSN` explicitly to the
> deployed broker's host and the environment's real password. The DSN carries the
> connection and the vhost only — the exchange and queue live in
> `config/packages/messenger.php`: in `libs/php/config` for an API whose own
> `messenger.php` imports it (the queue named after its `lychen.service`
> parameter), in the API's own file otherwise.

> **Runtime config (Dokploy, outside this repo):** the API composes resolve their
> image as `${IMAGES_PREFIX:-}<project>:${IMAGE_TAG:-latest}`. After this change,
> the staging/prod `IMAGES_PREFIX` for the three APIs must be set to
> `ghcr.io/lychen-lab/lychen/` (the frontends already hardcode the full path). The
> same variable also drives prefixed names in dev/CI, so verify local stacks still
> resolve before rolling it out.

## Central Mercure hub

All three APIs share **one** [Mercure](https://mercure.rocks) hub
([`projects/common/mercure`](../projects/common/mercure/)), the way they already
share `common/rabbitmq` and `common/mailpit`. Mercure pushes real-time updates to
browsers over SSE; the hub is the broker sitting between the APIs (publishers)
and the apps (subscribers).

Each API gets its **own hub**, under its own path prefix, with its **own JWT
keys** and its **own Bolt transport**:

```
http://mercure/tera/.well-known/mercure
http://mercure/espace/.well-known/mercure
http://mercure/flora/.well-known/mercure
```

That is the same isolation the broker gets from per-vhost credentials. It matters
because Mercure authorises purely by JWT signature: with a single shared key, any
API could mint a token granting itself `subscribe` on another domain's topics.
With a key per tenant, a token signed by `espace` is rejected (401) by the `tera`
hub, and the separate transports mean two APIs publishing the *same* topic URI
never see each other's updates. (Each hub is also *named* after its tenant: the
1.x hub shares one transport between hubs of the same name.)

The hub runs **Mercure 1.x** and speaks the **1.0 protocol**, whose tokens are OAuth 2.0
access tokens ([RFC 9068](https://www.rfc-editor.org/rfc/rfc9068)): an `at+jwt` header, an
`exp`, and `authorization_details` instead of the old `mercure` claim. On top of the
signature, each tenant checks two claims, both fixed by `entrypoint.sh`:

| Claim | `espace` value | Why |
| --- | --- | --- |
| `iss` | `urn:lychen:espace-api` | The tenant's only trusted issuer, bound to its keys. A fixed name: the keys, not the issuer, keep tenants apart. |
| `aud` | `$MERCURE_PUBLIC_ORIGIN/espace/.well-known/mercure` | The tenant's pinned *resource identifier*, i.e. its public URL. Unpinned, the hub would expect `<origin>/.well-known/mercure` — without the tenant prefix — and a different one for the internal URL the APIs publish to. |

Clients must speak 1.0 too: subscribers select topics with `match=` (exact) or
`match_urlpattern=` ([URL Patterns](https://urlpattern.spec.whatwg.org), `:uuid` rather
than `{uuid}`) and resume with `last_event_id=`; the token goes in an
`Authorization: Bearer` header or a cookie, **never in the URL** — the `authorization`
query parameter is gone. The `espace` example below does all of it.

A Caddyfile cannot loop over a list, so the per-tenant blocks are rendered at boot
by [`entrypoint.sh`](../projects/common/mercure/entrypoint.sh) from these
variables:

| Variable | Default | Purpose |
| --- | --- | --- |
| `MERCURE_PUBLIC_ORIGIN` | — (dev: `http://localhost:8800`) | **Required.** Where browsers reach the hub, e.g. `https://mercure.lychen.org`. Each tenant's resource identifier is built from it, so it must agree with the APIs' `MERCURE_PUBLIC_URL`. |
| `MERCURE_TENANTS` | `tera espace flora` | Space-separated hubs to provision. One per API, `[a-z0-9-]`. |
| `MERCURE_<TENANT>_PUBLISHER_JWT_KEY` | a dev key (`http` origin only) | HMAC key validating that tenant's *publisher* tokens, e.g. `MERCURE_TERA_PUBLISHER_JWT_KEY`. |
| `MERCURE_<TENANT>_SUBSCRIBER_JWT_KEY` | a dev key (`http` origin only) | Same, for *subscriber* tokens. |
| `MERCURE_EXTRA_DIRECTIVES` | — | Extra `mercure` directives applied to every hub. The 1.x hub refuses unknown directives instead of ignoring them. |
| `MERCURE_<TENANT>_EXTRA_DIRECTIVES` | — | Extra directives for that hub alone — this is where production `cors_origins` goes. |
| `MERCURE_JWT_ALG` | `HS256` | Signing algorithm for every key. |
| `MERCURE_VERSION` | `v1.1.4` | Image tag (`dunglas/mercure:<version>`). |

The rendered Caddyfile holds **no secrets** — it references keys as
`{env.MERCURE_TERA_PUBLISHER_JWT_KEY}`, which Caddy resolves at runtime. When a
key is left empty the hub falls back to an in-repo development key. Those keys are
public, and anyone holding one can publish to, and subscribe to, everything on
that hub, so they only ever serve an `http` origin (local dev), where the hub says
so loudly at boot:

```
lychen: WARNING using built-in development JWT keys for: tera/publisher …
```

Behind an `https` `MERCURE_PUBLIC_ORIGIN` the hub **refuses to start** instead: it
names each tenant and variable still on a development key (left empty, or set to
the in-repo value) and exits rather than serving them. Nothing else reports it:
the deploy job only queues the Dokploy deploy and checks nothing afterwards for a
service running an upstream image, so the deploy looks done while the container
exits and restarts in a loop (`restart: unless-stopped`). **Read the hub's logs
after changing its env.** One process serves every tenant, so a single tenant
left on a dev key stops live updates for all of them.

The compose hands its whole environment to the container (`env_file: .env`,
which Dokploy writes from the compose env), as `common-rabbitmq`'s does, so
adding a tenant needs no change to `compose.yml`: append it to `MERCURE_TENANTS`
and set its two keys, in the environment. Locally, put overrides in
`projects/common/mercure/.env`; the dev values of `compose.override.yml`
(`MERCURE_PUBLIC_ORIGIN`, `MERCURE_EXTRA_DIRECTIVES`) win over it.

### Dev

`moon run <api>:dev` starts the hub alongside mailpit and the broker. It is permissive
there and only there — the `playground` directive turns on `anonymous`,
`subscriptions`, the debugger and `cors_origins *` — set from
[`compose.override.yml`](../projects/common/mercure/compose.override.yml), which also
sets `MERCURE_PUBLIC_ORIGIN`. The Mercure debugger is at
<http://localhost:8800/tera/.well-known/mercure/debug/> (`MERCURE_PORT` to move it).

### To deploy it, first (outside this repo)

1. Create the Compose service in Dokploy from `projects/common/mercure`, and set
   `MERCURE_PUBLIC_ORIGIN` to the hub's public origin (step 3), a **fresh random key**
   for every `MERCURE_<TENANT>_{PUBLISHER,SUBSCRIBER}_JWT_KEY` in its env, and a
   `MERCURE_<TENANT>_EXTRA_DIRECTIVES` naming that app's origin, e.g.
   `cors_origins https://app.tera.lychen.org`. Every tenant of `MERCURE_TENANTS`
   (`tera espace flora` when unset) needs both keys, or the hub refuses to start:
   narrow it to the APIs that use the hub, only `espace` today.
2. Add its compose id as the `COMMON_MERCURE_DOKPLOY_ID` secret in the `staging`
   and `production` GitHub Environments — the deploy workflows already name it (see
   [Staging](#staging-continuous)). Without it the deploy job fails.
3. Attach the API composes to the same Docker network as the hub, and route a
   domain to the hub container's port `80` so browsers can reach it.

> **Until those steps are done, deploys of `common-mercure` fail, and `espace-api`
> publishes into the void.** Publishing is best-effort — the API logs a warning and
> keeps serving — so nothing breaks, but the app shows no live updates.

### How an API publishes: the `espace` example

`espace-api` is wired end to end on area proposals. Copy it for another resource, or
another API.

**API** ([`projects/espace/api`](../projects/espace/api/)):

- `symfony/mercure-bundle` and `lcobucci/jwt`, configured in
  [`config/packages/mercure.php`](../projects/espace/api/config/packages/mercure.php) to
  publish through the tenant's hub with the tenant's **publisher** key, and to mint
  subscriber tokens with its **subscriber** key (the bundle's `publisher` / `subscriber`
  options). Both carry the RFC 9068 claims the hub checks: `iss`, `sub` and `client_id`
  set there, `aud` left to the bundle — the hub's public URL, which is the tenant's
  resource identifier.
- [`AreaProposalMercureListener`](../projects/espace/api/src/Doctrine/Listener/AreaProposalMercureListener.php)
  publishes every committed change to an area proposal through
  [`ResourceUpdatePublisher`](../projects/espace/api/src/Mercure/ResourceUpdatePublisher.php):
  API writes, but also fixtures, commands and — once they exist — Temporal activities.
  A published proposal goes whole; any other place, like a deletion, goes as its `@id` alone,
  since every signed-in user may subscribe and the API hides it from most of them.
  API Platform's own `mercure: true` cannot do this: its Doctrine listener only publishes
  entities that are resources themselves, and espace's resources are DTOs mapped from
  entities.
- Updates are **private**, and their topic is the resource IRI **path**
  (`/api/area_proposals/{uuid}`) rather than its absolute URL. A change made outside an
  HTTP request has no host to build a URL from, and would otherwise land on a topic
  nobody listens to.
- `GET /api/mercure_subscription` gives a signed-in user the hub's public URL and a
  one-hour token signed with the tenant's **subscriber** key, whose subject is that user,
  granting the URL patterns listed in
  [`MercureSubscriptionProvider::TOPICS`](../projects/espace/api/src/Api/Resource/MercureSubscription/Provider/MercureSubscriptionProvider.php)
  (`/api/area_proposals/:uuid`). A token handed to a browser can never publish.
- An unreachable hub is logged, not raised: real-time is a convenience over the API, not
  part of its contract, and the write it reports is already committed.

**App** ([`projects/espace/app`](../projects/espace/app/)):

- [`useEspaceLiveUpdates()`](../libs/vue/business/espace/api/mercure/useEspaceLiveUpdates.ts),
  called once by the layout of the signed-in screens, gives the API-agnostic
  [`useLiveResources`](../libs/vue/api-query/mercure/useLiveResources.ts) the resources to follow
  and `GET /api/mercure_subscription`. Its
  [`useMercure`](../libs/vue/api-query/mercure/useMercure.ts) fetches a token and opens an event stream on the hub. A native `EventSource` cannot set
  headers and the 1.0 hub accepts no token in the URL, so it uses the
  [`eventsource`](https://www.npmjs.com/package/eventsource) package, which streams over
  `fetch` and sends the token as an `Authorization: Bearer` header. (The other 1.0 option, a
  cookie, only works when the hub shares a parent domain with the API.) Dropped connections
  resume on their own with a `Last-Event-ID` header; when the hub turns a token down, the
  composable reconnects with a fresh one and `last_event_id`, so nothing published in between
  is lost.
- The endpoint composables know nothing of it: a pushed payload, the same as a `GET` response,
  replaces the item wherever the query cache holds it, and the lists on screen are refetched at
  once: every open front that shows one asks the API for it at each change
  ([the rules](conventions/api-front-libs.md#the-api-part)).
- Each open tab holds one connection. Over HTTP/1.1, as on the local hub, a browser opens six per
  server at most: a seventh tab gets no update. HTTP/2 has no such limit.

**Configuration**, on the API's compose (the dev defaults live in
[`compose.yml`](../projects/espace/api/compose.yml)):

| Variable | Dev default | Purpose |
| --- | --- | --- |
| `MERCURE_URL` | `http://mercure/espace/.well-known/mercure` | Where the API publishes: the internal URL. |
| `MERCURE_PUBLIC_URL` | `http://localhost:8800/espace/.well-known/mercure` | Where browsers connect, and the `aud` of every token: must be the hub's `MERCURE_PUBLIC_ORIGIN` followed by `/espace/.well-known/mercure`, or the hub answers `401 invalid_token`. |
| `MERCURE_JWT_SECRET` | the hub's dev `espace` publisher key | Must equal the hub's `MERCURE_ESPACE_PUBLISHER_JWT_KEY`. |
| `MERCURE_SUBSCRIBER_JWT_SECRET` | the hub's dev `espace` subscriber key | Must equal the hub's `MERCURE_ESPACE_SUBSCRIBER_JWT_KEY`. |

> **Keys must be at least 32 bytes.** The hub accepts shorter ones, but `lcobucci/jwt`
> refuses to sign with an HMAC-SHA256 key under 256 bits — so a short key only fails on
> the API side, at the first publish.

To make another resource live: publish it from a listener like
`AreaProposalMercureListener` (whole only when every signed-in user may read it), add its IRI as
a URL pattern to `MercureSubscriptionProvider::TOPICS`, and its line to `useEspaceLiveUpdates`.
For another API, repeat the bundle setup with that API's tenant keys and its issuer,
`urn:lychen:<tenant>-api`.

## Prefer a forward fix

A rollback is a stopgap. Once the incident is contained, revert the bad change on
`main` (`git revert <sha>`); the normal pipeline rebuilds and redeploys staging,
and the fix ships to production in the next release. That keeps `main` and what's
deployed in sync.
