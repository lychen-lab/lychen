# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Lychen is an environmental and agricultural symbiosis platform connecting food producers, consumers, researchers, and local communities. It is a **monorepo managed by [Moonrepo](https://moonrepo.dev/)** with multiple frontend apps and backend APIs organized by domain.

## Toolchain Setup

Toolchain versions are enforced via [proto](https://moonrepo.dev/proto) (`.prototools`):

- Node 26.15.0, Yarn 4.19.0, Moon 2.6.9
- No PHP on the host: the APIs run in their containers, php-cs-fixer runs from its official
  image and PHPStan from the monorepo's own (`tools/phpstan/Dockerfile`, built on first use by
  `.moon/scripts/phpstan.sh`, the editor's runner).
- `.prototools` is the single source of truth: `.moon/toolchains.yml` leaves `node` and `yarn`
  unpinned so moon inherits them, and `package.json#packageManager` must match the Yarn version.

```bash
proto install    # Install all required toolchain versions
```

`yarn.lock` must be committed in sync with the `package.json` files: CI installs with Yarn's
default immutable mode and fails on any lockfile drift. After changing a dependency, run
`yarn install` (moon also runs `yarn dedupe`) and commit the resulting `yarn.lock`.

The root `package.json` holds only the tools that moon tasks call by bare name (eslint,
prettier, vitest, vue-tsc), their plugins and peers, and what the root's own configs import;
whatever a workspace's code or config imports otherwise, that workspace declares. An external
package that two or more workspaces declare (the root included) has one range, in the `catalog`
of `.yarnrc.yml`, and each writes `"<package>": "catalog:"`: a bump edits that line, then
`yarn.lock`, whose change redeploys every deployed frontend (`docs/deployment.md`). Yarn
constraints (`yarn.config.cjs`, run by the `yarn-constraints` workspace check) enforce it, with
`workspace:*` for internal dependencies and `"private": true` and an `@lychen/*` name for every
workspace; `yarn constraints --fix` fixes what it can. Each root `resolutions` entry is recorded
in `yarn.config.cjs` with its advisory and when it goes: a same-major security floor, or an
override scoped to its parent (`<parent>/<package>`) when it forces another major. The
constraints also report a resolution that applies to nothing in `yarn.lock` and a catalog entry
that no workspace uses: remove them. The Yarn workspaces are the listed depths only
(`projects/*`, `projects/*/*`, `libs/*/*`, `libs/*/*/*`, `tools/*`, `.github/scripts`): a
workspace elsewhere needs its glob.

## Key Commands

All tasks run through Moon. Use `moon run <project-id>:<task>`, or `moon run :<task>` (colon
prefix) for workspace-wide tasks: moon 2.6 has no `moon <project-id>:<task>` shorthand.

### Common task interface

Every project implements the same task names, whatever its stack, so CI never needs to know
which stack a project uses. A project only defines the tasks that apply to it (a Symfony API has
no `build`, a local compose service has no `lint`).

The `compose-local` tag marks projects that also run locally as a compose stack (`up`, `down`,
`dev`): the APIs and the common services. The `dokploy` tag is the deployment one. A frontend's
`compose.yml` only serves Dokploy, so frontends never get `compose-local`. Those tasks never run
in CI (`runInCI: false`). moon turns a dependency on another project's task into a project
dependency (an API's `dev` starting `common-mailpit:up` makes the API depend on
`common-mailpit`); the CI's affected projects (`moon-affected-projects-list`) skip it when every
task it targets has `runInCI: false`. So a task of another project that an API's local tasks
start needs `runInCI: false` itself, or a change to that project rebuilds and redeploys the API
(the `deploy-deps` workspace check fails).

| Task | Vue / TypeScript | Symfony API | Local compose service |
| --- | --- | --- | --- |
| `dev` | `yarn dev` | `up` + mailpit, Mercure, RabbitMQ | `up` |
| `lint` / `lint-fix` | ESLint, after `typecheck` (vue-tsc) | PHPStan, after `doctrine:schema:validate` | — |
| `format` / `format-fix` | Prettier | php-cs-fixer (root config, Docker image) | — |
| `audit` | Known vulnerabilities in `yarn.lock`, once for every workspace: `workspace-checks:audit` (`yarn npm audit --all --recursive`) | Known vulnerabilities in `composer.lock` (`composer audit`, Docker image) | — |
| `build` | `yarn build` | — | — |
| `docker-build` | Image for the runner's platform | Production image for the runner's platform | — |
| `docker-push` | Multi-platform image, pushed to ghcr (with `IMAGE_PUSH=true`, deploy.yml only) | Multi-platform image, pushed to ghcr (same) | — |
| `test` | Vitest | Every PHPUnit testsuite (local only) | — |
| `test-functional` | — | PHPUnit testsuites `functional` and `unit` | — |
| `test-security` | — | PHPUnit testsuite `security` | — |
| `test-e2e` | Playwright, in a `tests-e2e` project (`tag-playwright.yml`) | — | — |

The same tasks run locally and in CI. A Symfony API's tasks (`tag-symfony.yml`) run as they are
locally, in its dev container or from a tool's image (`audit`: Composer's), and know nothing
about CI; `symfony-ci.yml` adds the test image and the test database under those that run in
the container in CI (`ci-*` helpers, `runInCI: only`).

Repository-wide checks (no file over 1 MiB…) live in `tools/workspace-checks/checks/`, one
module each, and run as `workspace-checks:lint` in the QG's Lint job, on every PR. To add one,
add a `checks/<name>.mjs` (interface in `run.mjs`): the task's inputs already cover the whole
workspace. That `lint` first runs ESLint on the checks' own code (frontend.yml's `lint`, renamed
`eslint`), so every PR's Lint job installs the JavaScript dependencies.

A tasks file reaches the projects that match all of its `inheritedBy` conditions (tag, stack,
layer, language…; moon has no condition on a single task). Stack-specific additions to a shared
task go in their own file under the same task id, e.g. `tag-docker.yml` builds any image and
`frontend-docker.yml` (`tag: docker` + `stack: frontend`) adds the frontends' `build` and
shared Dockerfile. Files merge in `inheritedBy.order` (default 500 for a tag condition, +100 for
a stack, then by file name): set `order` when the merge order matters.

Every TypeScript or JavaScript project, Vue included, sets `stack: frontend`, the condition of
`frontend.yml`, and the `frontend-stack` workspace check fails on one that does not (an exception
is listed in the check with its reason). Node tooling too (`tools/workspace-checks`,
`.github/scripts`): a Yarn workspace each, without the `typecheck` and `test` it has no use for
(`workspace.inheritedTasks.exclude`).

A frontend's checks follow what it depends on (`frontend.yml`). `lint`, `typecheck` and `test`
take `project://^` (the direct dependencies' files), `/package.json` and `/yarn.lock` as inputs,
`format` the last two. `typecheck` also depends on `^:typecheck` and on `^:changed`, a noop that
every TypeScript project has (`typescript.yml`): the QG's Lint job runs `moon ci
--include-relations --downstream deep`, which follows it, so a change to any TypeScript library
reruns the typecheck and lint of every frontend above it. `test` reruns for its direct
dependencies only. The fixers (`lint-fix`, `format-fix`) keep the project's own files, so the
pre-commit hook never rewrites the projects that use a library.

A PWA or SSG frontend's `build` follows the same chain (`tag-pwa.yml`, `tag-ssg.yml`: its own
files, `project://^`, `^:changed`, and its asset libraries through `assets-sync`), and the QG's
Build job runs with the Lint job's flags: a library change rebuilds, and checks the image of,
only the frontends that use it. The build is never cached: moon leaves a dependency that has no
outputs (`changed`, `assets-sync`) out of a task's hash unless the dependency sets
`cacheStrategy: hash`, which every `changed`, `assets-sync` and asset link would need, and one
left without it would silently serve a stale build. CI keeps no cache, and a build takes seconds.

Every Symfony API is built from one Dockerfile, `libs/docker/symfony/Dockerfile` (dev, test and
production stages), with its own directory as the build context. What the APIs share comes from
named build contexts, which `.moon/scripts/docker-buildx.sh` passes and the API's compose files
declare (`additional_contexts`). `docker-symfony` is the shared Dockerfile's own directory
(`SHARED_DOCKERFILE`, set in `tag-symfony.yml`): PHP's `conf.d/` and the entrypoint, which an API
adds to with `frankenphp/conf.d/30-*.ini` or replaces with its own
`frankenphp/docker-entrypoint.sh`. `caddy-config` holds the Caddyfiles (below). Each
`BUILD_CONTEXT_<NAME>` variable of `tag-symfony.yml` adds one more: `packages` (`libs/php`, the
lychen/* bundles the test and production images bake in) and `phpstan-tools` (`tools/phpstan`,
the one PHPStan toolset, which the APIs' lint runs in their dev or test image and the editor from
its own; its composer files are inputs of `lint`, not a dependency, so a PHPStan bump reruns the
lint and redeploys nothing). An API that needs something else puts its own `Dockerfile` at its
root: `docker-buildx.sh` (`docker-build`, `docker-push`, `ci-test-image`) then takes it instead
of the shared one, and the API drops `dockerfile` from its `compose.override.yml`. The frontends
tagged `docker` follow the same rule with `libs/docker/frontend/Dockerfile` (`SHARED_DOCKERFILE`
in `frontend-docker.yml`), which copies its entrypoint from its own directory, passed by
`docker-buildx.sh` as the `docker-frontend` build context.

Caddy follows the same rule (`libs/caddy/README.md`): one Caddyfile per kind of project
(`libs/caddy/pwa`, `ssg`, `symfony`), passed to the image build as its `caddy-config` context
(`SHARED_CADDY_CONFIG` in `tag-pwa.yml`, `tag-ssg.yml`, `tag-symfony.yml`; `additional_contexts`
in an API's compose files). A project adds to it with fragments in its
`Caddyfile.d/{global,site,extra}/` (an API's under `frankenphp/`), or replaces it with its own
`Caddyfile`: it never copies it. Each config is a moon project (`caddy-pwa`, `caddy-ssg`,
`caddy-symfony`) in the `dependsOn` of the projects whose image uses it, like `docker-symfony`
and `docker-frontend`, so that a change to it redeploys them.

```bash
moon run tera-app:dev        # Start dev server for a project
moon run storybook:dev       # Component workshop
moon run :build              # Build all projects
moon run :lint               # Check all projects
moon run :format-fix         # Auto-fix formatting
moon run tera-api:lint       # PHPStan (and schema validation) for one API
```

The pre-commit hook (`.moon/scripts/pre-commit-fix.sh`, `vcs.hooks` in `.moon/workspace.yml`) runs
`format-fix` and `lint-fix` on the affected projects, then restages the files that were staged.
It skips PHP projects (their fixer needs Docker): run `moon run <project>:format-fix` by hand.

PHP has one code style for the whole monorepo, as ESLint and Prettier do: `/.php-cs-fixer.php`.
Every PHP project (APIs and `libs/php/*`) inherits `format` / `format-fix` from
`.moon/tasks/php.yml`, which runs `.moon/scripts/php-cs-fixer.sh`: php-cs-fixer from its official
Docker image (version pinned there), so it needs neither PHP on the host nor the API's container.
VSCode formats PHP on save with the same script and config (`junstyle.php-cs-fixer`). Never set
rules or paths on the command line, only in the root config.

PHPStan debt is frozen in each API's `phpstan-baseline.neon`: new code must pass
clean, fixing an error means deleting its baseline entry, and CI rejects a PR whose
baseline grows. A PR needs the `QG | Gate` check green: the QG workflow runs the static
checks (`lint`, `format`, `audit`, `build` + `docker-build`), then the tests (`test`,
`test-functional`, `test-security`, `test-e2e`), each with `moon ci`. Its `Scope | Myko agent`
job fails a PR from a `myko/` branch, the prefix of Myko's night agent (never use it for other
work), that changes a file outside `projects/myko/agent-scope.json`.

A PHP library (`libs/php/*`) has no PHPStan config of its own: one API analyses it, under its
level and baseline, its `phpstan.dist.neon` listing the library's code through
`vendor/lychen/<lib>/` (lychen/config: espace-api, lychen/model: tera-api, the other libraries:
flora-api; the SDKs' `generated/` code: none). A new library goes in the `paths` of one API that
depends on it, one that uses its traits if it has any (PHPStan analyses a trait only through the
classes that use it): the `php-libraries-analysed` workspace check fails on a library that no
API, or more than one, analyses. A library commits no `composer.lock`
(`libs/php/api-sdk-config`'s, the JanePHP pin, is a configuration's, not a library's).

### Testing

**E2E (Playwright):** one `projects/<domain>/tests-e2e` project per app, tagged `playwright`
(`.moon/tasks/tag-playwright.yml`), in the frontend stack for `lint`, `format` and `typecheck`
but without its vitest `test` (`workspace.inheritedTasks.exclude`). QG runs every affected
`test-e2e` but tera's, which needs a running stack and a real Zitadel (`runInCI: false`). Tera's
suite also runs Firefox: install it with `npx playwright install chromium firefox`.

```bash
moon run myko-tests-e2e:test-e2e                       # Run a suite (first: npx playwright install chromium)
moon run myko-tests-e2e:test-e2e -- tests/some.spec.ts # Run a single test file
moon run myko-tests-e2e:open                           # Open Playwright UI
moon run myko-tests-e2e:report                         # Open the last HTML report
```

**PHP (PHPUnit)**, in the API's dev container (`.moon/tasks/tag-symfony.yml`), from anywhere in
the repository; replace `tera-api` with any API's id:

```bash
moon run tera-api:test                                   # Run the whole suite (local only)
moon run tera-api:test -- tests/Functional/SomeTest.php  # Run a single test file
moon run tera-api:test -- --filter testMethodName        # Run a single test method
moon run tera-api:test-functional                        # Run the unit and functional suites, as the CI does
moon run tera-api:test-security                          # Run the security suite, as the CI does
moon run tera-api:load-fixtures                          # Purge the dev database, load the fixtures
```

Arguments after `--` are appended to the phpunit command. `test-functional` and `test-security`
already select their suites, so give a single file to `test`.

An API's tests sit in `tests/Unit` (no kernel, no database), `tests/Functional` or
`tests/Security`, each a testsuite of its `phpunit.xml.dist` (helpers elsewhere, e.g.
`tests/Utils`). Declare a suite once its directory exists: PHPUnit 13 stops on a missing one.
The CI runs them by suite (`test-functional` already selects `unit`): the `phpunit-suites`
workspace check (`tools/workspace-checks`) fails on a test that no suite the QG runs covers, and
on a task that runs PHPUnit in CI outside the QG's test matrix.

## Repository Structure

Every moon project, with what it is for, its layer, stack and tags, is listed in
[`docs/projects.md`](docs/projects.md), generated from each moon.yml's `project.description` by
`moon run workspace-checks:project-catalogue` (the `project-catalogue` workspace check fails when
it is out of date or a project has no description). The map below gives the folders:

```
/projects          # Applications (the things that run)
  /tera            # Main agricultural platform
    /CLAUDE.md     # Tera's projects and libraries, and what to read before changing them
    /api           # Symfony REST API (PHP, ports in its compose.override.yml). Read docs/tera/architecture.md (DTO resources, voters, uuids) before changing it.
    /app           # Vue 3 SPA (PWA, ~port 5800)
    /website       # Static marketing site (SSG)
    /tests-e2e     # Playwright E2E tests
  /espace          # Another domain product (api/app/website, same structure as tera)
    /CLAUDE.md     # Project-specific context, read it before working in this project. It points to docs/espace/architecture.md: what is built (DTO resources, listing lifecycle and moderation, Mercure), then the target Temporal/Novu/Minio design, not implemented yet.
  /flora           # Flora domain (API only)
    /CLAUDE.md     # Flora's projects and libraries, and what to read before changing them
  /myko            # Mushroom cultivation (api/app). Read projects/myko/CLAUDE.md and docs/myko/spec.fr.md first.
  /robust          # Robust, a catalog application (a territory's local actors): its marketing site only (SSG, parked)
  /storybook       # Component workshop (Storybook 10)
  /website         # Main Lychen website (SSG)
  /zitadel         # Self-hosted Zitadel identity provider (Dokploy-deployed)
  /common          # Shared infra: central RabbitMQ, central Mercure hub, mailpit, MCO, lychen-network (README.md: deployed or local only)

/libs              # Reusable libraries
  /css/core        # Tailwind design tokens, and the fonts (emitted by each frontend's Vite build)
  /typescript/     # TypeScript libraries, incl. the API SDKs (<api>-api-sdk), their client (api-client), the front's business model (front-model-business), api-mapping and the applications catalog (applications: every application's alias and the catalog's types)
  /vue/            # Vue component/composable libraries, incl. each domain's lib (tera, myko: its components and the labels of its codes), each API's front lib (<api>-api), api-query, the catalog's UI (applications, with the feature lists no frontend shows yet) and drawio (the sites' diagrams, rendered from their diagrams/*.drawio sources)
  /php/            # PHP/Symfony bundles and libraries, the APIs' PHP SDKs (<api>-api-sdk) and their generator's configuration (api-sdk-config)
  /assets/         # Shared brand/content assets per domain (logos, icons) and the catalog's covers (applications), linked into the public/ of `asset` frontends by assets-sync (.moon/tasks/tag-asset.yml)
  /events/         # Example body (JSON) of each event a domain publishes on the bus, read by the tests of its producer and consumers, see its README
  /vite/           # The frontends' Vite configs, called from each vite.config.ts: ssg (defineSsgViteConfig, SSG scaffold), pwa (definePwaViteConfig)
  /caddy/          # Shared Caddyfiles (pwa, ssg, symfony), see its README
  /docker/         # Shared Dockerfiles (frontend image, Symfony APIs' image)

/docs              # Long-form docs (deployment, decisions, audits) and one folder per domain, docs/<domain>/ (tera, espace, myko). In English, with the exceptions CONTRIBUTING.md lists

/templates         # `moon generate` templates (api-sdk, php-api-sdk, typescript-lib, vue-lib); no API template (see Backend)

/tools             # Repository tooling
  /workspace-checks # Repository-wide checks (moon project, run by the QG Lint job) and the docs/projects.md generator
  /phpstan         # The one PHPStan toolset: the APIs' lint and the editor's image (.moon/scripts/phpstan.sh)

/.moon             # Moonrepo configuration
  workspace.yml    # Workspace constraints, VCS hooks
  toolchains.yml   # Node, Yarn, TypeScript, Composer settings
  hooks/           # Git hooks moon writes from workspace.yml (never edit them; their scripts sit in scripts/)
  tasks/           # Shared task definitions (assets-library.yml, frontend.yml, frontend-docker.yml, php.yml, php-api-sdk.yml, symfony-ci.yml, symfony-docker.yml, typescript.yml, tag-*.yml)

/.github           # GitHub configuration: workflows, their composite actions (actions/)
  /scripts         # The workflows' Node scripts (moon project github-scripts: Myko's scope check, linted and formatted like any JS project)
```

A path gives the moon id, so that each can be found from the other:

- A library sits at `libs/<language>/<name>`, two levels deep, never in a folder under another
  library. `<language>` is `typescript`, `vue`, `php` or `css`, or for configuration and data its
  kind (`vite`, `caddy`, `docker`, `assets`, `events`). `<name>` is a domain (`tera`), a domain
  and a kind (`tera-api`, `tera-api-sdk`) or a concern (`router`, `components-core`). Its moon id
  is `<language>-<name>` (`typescript-tera`, `vue-router`), its package `@lychen/<id>` for
  TypeScript and Vue (`@lychen/vue-router` is not the npm `vue-router`, as `@lychen/vue-i18n` is
  not `vue-i18n`) and `lychen/<name>` for PHP. The one exception: a PHP library's moon id is
  `lychen-php-<name>` (`lychen-php-event-bus`), from which the OpenAPI sync workflow derives each
  PHP SDK's target. The generators follow the rule, and the `lib-paths` workspace check fails on a
  library that does not.
- A project sits at `projects/<domain>/<kind>` for a product and at `projects/common/<service>` for
  a shared runtime service; its moon id is the two folder names (`tera-api`, `common-mercure`). The
  one exception: `projects/common/lychen-network`, named after the Docker network it creates, is
  `common-network`. Developer tooling sits at `tools/<name>`, id `<name>` (`workspace-checks`), the
  workflows' own scripts in `.github/scripts` (`github-scripts`). Three projects sit at the top of
  `projects/`, their folder's name as id: `zitadel` and `website`, as moving them would change
  their Dokploy compose paths in every environment, and `storybook`, the component workshop, a
  frontend application of no domain.

## Architecture

### Frontend (Vue 3 + Vite + Tailwind CSS)

- **Composition API** with `<script setup lang="ts">` — no Options API
- **Component layers**, lowest first. A library's moon.yml carries its layer's tag, and
  `constraints.tagRelationships` (`.moon/workspace.yml`) checks every `dependsOn` entry,
  development ones included: a library depends only on its own layer and those in brackets.
  - `foundation` [none], no component but the icons: `libs/css/core` (design tokens),
    the framework-free `libs/typescript/*` (but the SDKs, `api-client` and
    `api-sdk-config`), `libs/vue/icons`, `libs/vue/i18n` (set-up, helpers) and the other UI-free
    `libs/vue/*` (`unhead`, `router`, `zitadel`, `api-query`)
  - `ui-core` [foundation]: `libs/vue/components-core` → Base UI (buttons, inputs, dialogs, tables)
  - `ui-shared` [foundation, ui-core], composites on core: `components-extra` (logo, effects,
    kanban, gantt), `components-app` (an app's menus, settings, dialogs; Tera's), `color-scheme`
  - `ui-website` [foundation, ui-core, ui-shared], the websites' kit: `applications` (Lychen's
    app catalogue), `components-website` (sections, footer, language switch), `layouts`,
    `drawio`, `sustainable-development-goals`
  - `api-sdk` [no rule]: the API SDKs, TypeScript and PHP (below)
  - `api-client` [foundation, api-sdk]: `libs/typescript/api-client`, the SDKs' client, in a
    layer of its own because its tests run on espace's SDK (exception)
  - `api-front` [foundation, api-client, api-sdk]: the API front libs (`libs/vue/<api>-api`,
    below), no component
  - `domain` [all of the above but `api-sdk`]: `libs/vue/<domain>` → Domain-specific components
    (`tera`, `espace`, `myko`), typed on the front model's concepts
  - No tag, so no tagged library may depend on them: `libs/vite/*`, `libs/assets/*`,
    `api-sdk-config`
- **Headless components** via Reka UI, styled with Tailwind CSS v4
- **Server state** managed by Tanstack Query; table logic via Tanstack Table
- **Forms** via TanStack Form (`@tanstack/vue-form`): `useForm` in the form, its fields from
  `libs/vue/components-core/form` inside `<Form :form="form">` (`<FormField name>` binds its
  control to `field.state.value`, `field.handleChange`, `field.handleBlur`). A zod schema is a
  validator as is (Standard Schema); TanStack Form never gives its output, so `onSubmit` parses
  the values with it. An error shows once its field is touched or the form submitted
- **Routing** via Vue Router 5; **auth** via Zitadel OIDC. An app's `main.ts` creates its auth
  (`createZitadelAuth(config)` from `libs/vue/zitadel`, from its `VITE_ZITADEL_*`; nothing happens
  on import), gives its token to the API libs (`configureApiClients`, see API SDKs), creates its
  router from it (`createAppRouter(auth)`, the layout route's `meta: auth.protectedRouteMeta`),
  provides it and awaits `auth.startup(router)` before it mounts. Components read it with
  `useZitadelAuth()`. myko-app wraps it in its own `Auth`, with a fake login in development
- **Translations** (vue-i18n, `fr-FR` the default, and `en-US`): a view's or a component's
  strings sit in an `i18n/` folder next to it (`fr-FR.ts`, `en-US.ts`, and an `index.ts` giving
  `messages` and `TRANSLATION_KEY`). The labels of a domain's entities and codes (properties,
  states, kinds, permissions, the messages of its actions…), which several screens need, live in
  that domain's vue lib, one composable per family: `libs/vue/<domain>/composables/use-<x>-labels/`.
  A new one gives a typed function per code, which returns an empty string for a value the front
  does not know (undefined), as myko's `useMushroomLabels` does (`mushroomLogStateLabel(state?)`);
  tera's (`useLandLabels`…) still return the prefixed `t`. Espace's labels still sit in its app's
  `src/i18n/`: its domain lib (`libs/vue/espace`) holds no label composable yet. Every `en-US.ts`
  is typed from the French map next to it (`import type frFr from './fr-FR'`,
  `export default { … } satisfies typeof frFr`), so a missing or extra key fails the typecheck. A
  new map is `.ts`: the older JSON maps cannot carry the type, so the `locale-parity` workspace
  check, which requires it, compares their keys instead
- **Websites** use Vite-SSG for static generation
- **Vite config**: a website's `vite.config.ts` calls `defineSsgViteConfig` (`libs/vite/ssg`), a
  PWA app's `definePwaViteConfig` (`libs/vite/pwa`), and passes only what is its own (`dirname`,
  port, mkcert host, manifest, extra plugins or `overrides`). Change a shared plugin, the mkcert
  guard or the PWA manifest and workbox options there, never in one project

### Backend (Symfony 8.1 + API Platform 5.0 + PHP 8.5)

- API Platform auto-generates REST APIs from Doctrine entities
- Each API's OpenAPI spec generates its TypeScript SDK (`libs/typescript/<api>-api-sdk`, see
  API SDKs below) and its PHP SDK (`libs/php/<api>-api-sdk`), through which another API calls
  it (see PHP API SDKs below)
- State management via Symfony Workflow; messaging via RabbitMQ — one **central**
  broker (`projects/common/rabbitmq`) shared by every API: a single durable topic
  exchange (`lychen.events`), one queue per service, routing keys shaped
  `<domain>.<aggregate>.<action>.v<n>`
- Events between APIs go through `libs/php/event-bus` (lychen/event-bus): recorded in an
  outbox in the transaction of the change, published by `lychen:event-bus:relay` under their
  type as routing key, handled once per service behind an inbox (`worker` and
  `outbox-relay` compose services). A service's queue receives its own `<domain>.internal.#`
  work and the event types listed for it in `projects/common/rabbitmq/subscriptions.conf`.
  Each event's format is its producer's example body, `libs/events/<domain>/<type>.json`:
  the producer's tests hold its payload to it, the consumers' tests feed it to their worker,
  and both APIs list `events-<domain>` in their `dependsOn` (`libs/events/README.md`). The
  `event-examples` workspace check fails on an event, declared or subscribed to, without its
  example, and on an example of no event; it takes every serialized type name of an API for an
  event's, but a background message's under `<domain>.internal.`
- Fixtures that refer to another API's data (tera's harvests of flora's plants) use the frozen
  ids of `libs/php/fixtures` (lychen/fixtures, a development dependency): the owner's fixtures
  create the entity with its id, the other API's store it. See its README before adding one.
- Real-time updates via Mercure (SSE) — one **central** hub
  (`projects/common/mercure`) shared by every API, each on its own path prefix
  with its own JWT keys
- FrankenPHP as PHP runtime in Docker; PostgreSQL 18 for storage (a local volume from an older
  major: `moon run <api>:db-upgrade`, see `docs/deployment.md`); Redis for cache
- Each API project has its own `compose.yml` (Postgres + Redis) for local
  development; RabbitMQ, Mercure and mailpit are shared via the `lychen-network`
- A new API has no generator: copy the newest one (`projects/myko/api`) and rename it (its moon
  id, the compose `name:` and every other `myko` value), with its own `project.description` (then
  `moon run workspace-checks:project-catalogue`) and host ports in `compose.override.yml` that no
  other API uses. Keep its `symfony.lock`: without it, Composer's Flex re-applies every recipe
  over the `.php` config. Its broker user comes from `RABBITMQ_SERVICES`
  (`projects/common/rabbitmq`), its deploy from a `<PROJECT>_DOKPLOY_ID` secret
  (`docs/deployment.md`)

### API SDKs

Every API's TypeScript SDK follows one norm, so that they all expose the same client:

- `libs/typescript/<api>-api-sdk`, project `typescript-<api>-api-sdk`, package
  `@lychen/typescript-<api>-api-sdk`, tag `api-sdk` (tasks in `.moon/tasks/tag-api-sdk.yml`).
- `@hey-api/openapi-ts` generates it in `generated/<api>-api/` (never edit it): the types, one
  `<Api>Api` class holding every operation, and the bundled fetch client. A hand-written
  addition sits next to `generated/`, listed with `./generated/*` in the package.json `exports`.
- Its `openapi-ts.config.ts` only calls `defineApiSdkConfig({ api, input })` from
  `libs/typescript/api-sdk-config`: the one configuration of every SDK (plugins, spec patches) and
  the only place `@hey-api/openapi-ts` is pinned. Change the generator there, never in one SDK.
- Its front lib's `use<Api>Api()` (`libs/vue/<api>-api`, see API front libs below) sets up its
  client with `createApiClient(createClient, { baseUrl, bearerToken? })` (`libs/typescript/api-client`).
  Every API's client therefore rejects on non-2xx responses and runs the same default
  interceptors (`defaultInterceptors()`): the JSON-LD / Merge Patch `Content-Type` of a write
  without one, and an `Error` naming the URL and status, the response's body as its `cause`. A
  caller reads that body with `readApiStatus(error)` and `readApiViolations(error)` /
  `readApiFieldErrors(error, byCode)` (a 422's violations) from the same lib, never from the message.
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
`docs/projects.md`. Scaffold its PHP SDK too (below): `OpenAPI | SDK sync`
(`.github/workflows/openapi-sdk-sync.yml`) reports the drift of both SDKs of every monorepo API a PR
affects, with nothing to add per API. Generation stays manual
(`docs/decouple-apis-from-frontends.md`): commit the regenerated SDK when the frontends should adopt
the new contract.

### PHP API SDKs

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
  The API declares the SDK in its `moon.yml` `dependsOn`, as any PHP library (Monorepo Wiring).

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

### API front libs

The frontends never call an SDK, so that an API's contract stops at the endpoint composables
and the components know no API at all:

- `libs/typescript/front-model-business` (`typescript-front-model-business`): the front's
  business model, one for every API, framework-free: its concepts (`area/AreaProposal`,
  `land/Land`, `person/PersonName`…), their states and the inputs of their forms. A concept is
  the front's own and follows no API representation: it may come from several endpoints, of
  several APIs. Every field of a concept is optional, as no endpoint gives them all, and it is
  identified by `id`, whatever the API calls it (uuid, ulid). An input types its fields from its
  concept (`title: NonNullable<AreaProposal['title']>`, `name?: Land['name']`). A state is an
  object of constants, `AREA_PROPOSAL_STATE = { Draft: 'draft', … } as const`, its type
  `ObjectValues<typeof AREA_PROPOSAL_STATE>` (`typescript-utils/transformers/ObjectValues`).
- Components type against these concepts only, and say which fields they need:
  `defineProps<{ proposal: WithRequired<AreaProposal, 'id' | 'title'> }>()`
  (`front-model-business/WithRequired`).
- `libs/typescript/<domain>` (`typescript-<domain>`): a domain's framework-free logic and the
  reference data that is no API concept (parsers, QR codes, label layouts, seeded codes). It may
  import front-model-business, never the reverse: a concept, its states and its form inputs are
  front-model-business's, whatever the domain. Components and pages compare against its constants,
  never an SDK's values. The API's front lib may hold them to the generated types (tera's
  `libs/vue/tera-api/modelCodes.ts`, types only): a regenerated SDK with a value added or removed
  then fails that lib's type-check, and the SDK stays free of the front's model.
- `libs/vue/<api>-api` (`vue-<api>-api`), one per API: the client (`client/use<Api>Api.ts`) and
  one composable per endpoint, whatever it does (reads, pages of a list, writes, workflow
  transitions, custom actions), in `endpoint/<resource>/<endpoint>/`, next to the resource's
  `queryKeys.ts`. Apps and components import a composable from its folder (`index.ts`), never
  the SDK or `use<Api>Api()`. The lib's package.json `exports` is its public API, never the
  client: `./endpoint/*` (each folder's `index.ts`) and, where the lib has them, the composables
  that span several endpoints, by file (`./composables/*`: `composables/use-<name>/use<Name>.ts`,
  myko's) and its Mercure wrapper (`./mercure/*`: espace's `useEspaceMercure`). ESLint
  (`eslint.config.js`) forbids the SDK and the client outside the lib.
- Environment: an API front lib reads its API's base URL from `VITE_<API>_API_URL`
  (`VITE_ESPACE_API_URL`, `VITE_TERA_API_URL`…) and nothing else, next to the shared
  `VITE_ZITADEL_*` (the app's auth) and `VITE_APP_ID`. A library declares each variable it reads in
  its own `env.d.ts` (augmenting `ImportMetaEnv`), a frontend those it reads or its `.env` sets in
  its `src/vite-env.d.ts`. The app's `.env` maps each one to a `${…}` placeholder that the image's
  entrypoint fills in from the container's environment (vite-plugin-env-runtime). A new app names
  that container variable after the `VITE_` one, without the prefix
  (`VITE_TERA_API_URL="${TERA_API_URL}"`); espace-app and myko-app keep `ESPACE_API_HOST` and
  `MYKO_API_HOST`, which Dokploy sets. Locally, a git-ignored `.env.local` sets the values, or a
  committed `.env.development` its non-secret defaults (myko-app's API URL), which wins over
  `.env.local` (only a `.env.development.local` overrides it).

An endpoint's folder holds its composable and its own mapping, one file each:

```
endpoint/area-activity/get-area-activities/   endpoint/area-activity/create-area-activity/
  useGetAreaActivities.ts                       useCreateAreaActivity.ts
  mapToModel.ts                                 mapToModel.ts
  index.ts                                      mapToRequest.ts
                                                index.ts
```

- `mapToModel` takes the SDK's response type (`ApiAreaActivitiesGetCollectionResponse`) and gives
  a concept, its fields listed one by one, never a spread. Its type, next to it, says which fields
  the endpoint always gives: `export type Model = WithRequired<AreaActivity, 'id'>` (a list's
  `Member`). Where a page passes an endpoint's data to a component, TypeScript checks that
  the one gives what the other needs. `mapToRequest` takes the concept's input and gives the
  SDK's request type (`Omit<ApiAreaActivitiesPostData, 'url'>`); an endpoint whose request is
  only a path builds it in the composable. A page's filters are the SDK's own
  (`ApiAreaActivitiesGetCollectionData['query']`).
- The composable calls `useQuery` or `useMutation` itself. It owns the URL (the SDK operation) and
  the mappers, in `queryFn` / `mutationFn`; its caller may change everything else. Its options are
  typed `ApiQueryOptions<Model>` / `ApiMutationOptions<Model, Variables>` (`libs/vue/api-query`):
  every Tanstack option but `queryFn` / `mutationFn`. The composable's `queryKey` and callbacks are
  defaults the options replace; its `enabled` is combined with what it waits for (an id). A
  mutation's cache upkeep is its default `onSuccess`, which refetches what the change makes stale
  (`detail(id)`, `lists()`, other resources a transition touches); a caller that only reacts
  to a success passes its callback to `mutate(variables, { onSuccess })` and keeps the upkeep. A
  component that may be gone before the answer (a dialog, a form) awaits `mutateAsync()` instead:
  Tanstack Query drops the callbacks given to `mutate()` with the component.
- A list loaded page after page is a second composable in its endpoint's folder, with the same
  `mapToModel` (espace's `useGetInfiniteAreaProposals`): `useInfiniteQuery`, options typed
  `ApiInfiniteQueryOptions<Collection<Member>>`, the next page being `page + 1` while the API
  gives `view.next`. Its `queryFn` passes its `signal` to the SDK: a refetch asks for the pages
  one by one, and must stop when the filters change.
- Keys: `createResourceQueryKeys<Filters>(api, resource)` gives `all`, `lists()`, `list(filters)`,
  `infiniteList(filters)` (its cached data has another shape than `list`'s), `details()` and
  `detail(id)`: every resource identifies its items by one string id. A read of an item's own
  goes under its key (`[...detail(id), 'workflow']`).
- Mappers build on `libs/typescript/api-mapping`: `optional`, `required`, `toDate`,
  `oneOf(AREA_PROPOSAL_STATE, data.place)` (one of the constants, undefined for any other),
  `withoutUndefined`, `toArray` (a list, each item mapped, empty when the API sends none) and
  `toCollection` (API Platform's Hydra collection as given, `member` mapped). Live data:
  `useMercure(subscribe, matchers, onUpdate)` (`libs/vue/api-query/mercure`), which an API's lib
  wraps with the request for its subscriber token, as `useEspaceMercure` does.

### Monorepo Wiring

- Workspace dependencies use `@lychen/<lib-name>` with `workspace:*` protocol. A TypeScript or Vue
  project declares each `@lychen/*` it imports (sources, CSS, Vite and Vitest configs) in its
  `moon.yml` `dependsOn` and in its `package.json`, and nothing else: `moon sync projects` writes
  the tsconfig references from `dependsOn` (moon 2.6 does not write `package.json`). The
  `lib-deps` workspace check fails on any drift; a dependency that is no import (a Dockerfile,
  the app an E2E suite tests) is allowlisted there with its reason. A third-party import goes in
  the importer's `package.json` too (`catalog:` once another workspace declares it, see Toolchain
  Setup), except the root's tools (eslint, prettier, vitest, vue-tsc and their plugins)
- Each project/lib has a `moon.yml` declaring a one-line `project.description` (listed in
  `docs/projects.md`), `dependsOn` and `tasks`
- In a PHP project, the `lychen/*` packages of `composer.json` are written by moon from `dependsOn`
  (the `composer` toolchain, on `moon sync projects` and before any task): `require`, `require-dev`
  for a dependency of `scope: development`, and the `versions` of the `../packages/*` repository.
  Declare a PHP library in `moon.yml`, never in `composer.json`, then update `composer.lock` with
  the `composer update <package>` the sync prints. The packages install as links
  (`pathRepositorySymlink: true` in `.moon/toolchains.yml`): the dev container mounts `libs/php` at
  `/packages`, so a library change is live in the API; on the host, `.moon/scripts/phpstan.sh` links
  `projects/<domain>/packages` to `libs/php`, so that `vendor/` resolves there too
- Global task definitions in `.moon/tasks/` are inherited by projects based on tags/layer
- Frontend and backend code are strictly separated — libs do not cross layers

## Code Conventions

- **TypeScript strict mode** everywhere; ESLint flat config with Vue + TS rules
- **No `console.log`** in production code (ESLint error)
- **YAML files** must use `.yml` extension (enforced)
- **Prettier**: 100-char line width, single quotes, trailing commas
- **Vue SFC order**: `<template>` → `<script>` → `<style>`
- **Props/emits**: `defineProps<T>()` and `defineEmits<E>()` with full TypeScript types
- **Library naming**: domain-driven (`tera`, `espace`, `flora`, `humu`, `kiro`, `kolo`, `meli`, `myko`, `novi`, `vara`, `robust`).
  `libs/{typescript,vue,assets}/<domain>` arrive with `projects/<domain>`: until then a planned
  application lives in the catalog only (its alias in `libs/typescript/applications`, its feature
  list and texts in `libs/vue/applications`, its cover in `libs/assets/applications`). A domain
  library reads its alias from the catalog, never the reverse. The feature lists stay out of
  `libs/typescript/applications`, which every domain library depends on (editing one would mark
  every app affected); `libs/vue/applications` also keeps, as data, those of the live
  applications that do not show theirs (myko's)
