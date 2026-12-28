---
paths:
  - '.moon/**'
  - '**/moon.yml'
  - '.github/**'
  - '**/{Dockerfile,Caddyfile,*.Caddyfile}'
  - '**/compose*.yml'
  - 'libs/{docker,caddy}/**'
  - 'tools/**'
  - '**/phpstan*.neon'
  - '.php-cs-fixer.php'
---

# Common task interface

All tasks run through Moon. Use `moon run <project-id>:<task>`, or `moon run :<task>` (colon
prefix) for workspace-wide tasks: moon 2.6 has no `moon <project-id>:<task>` shorthand.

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

| Task                    | Vue / TypeScript                                                                                                              | Symfony API                                                               | Local compose service |
| ----------------------- | ----------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------- | --------------------- |
| `dev`                   | `yarn dev`                                                                                                                    | `up` + mailpit, Mercure, RabbitMQ                                         | `up`                  |
| `lint` / `lint-fix`     | ESLint, after `typecheck` (vue-tsc)                                                                                           | PHPStan, after `doctrine:schema:validate`                                 | —                     |
| `format` / `format-fix` | Prettier                                                                                                                      | php-cs-fixer (root config, Docker image)                                  | —                     |
| `audit`                 | Known vulnerabilities in `yarn.lock`, once for every workspace: `workspace-checks:audit` (`yarn npm audit --all --recursive`) | Known vulnerabilities in `composer.lock` (`composer audit`, Docker image) | —                     |
| `build`                 | `yarn build`                                                                                                                  | —                                                                         | —                     |
| `docker-build`          | Image for the runner's platform                                                                                               | Production image for the runner's platform                                | —                     |
| `docker-push`           | Multi-platform image, pushed to ghcr (with `IMAGE_PUSH=true`, deploy.yml only)                                                | Multi-platform image, pushed to ghcr (same)                               | —                     |
| `test`                  | Vitest                                                                                                                        | Every PHPUnit testsuite (local only)                                      | —                     |
| `test-functional`       | —                                                                                                                             | PHPUnit testsuites `functional` and `unit`                                | —                     |
| `test-security`         | —                                                                                                                             | PHPUnit testsuite `security`                                              | —                     |
| `test-e2e`              | Playwright, in a `tests-e2e` project (`tag-playwright.yml`)                                                                   | —                                                                         | —                     |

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
