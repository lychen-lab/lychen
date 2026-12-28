---
paths:
  - '**/moon.yml'
  - '**/package.json'
  - '**/composer.json'
  - '.moon/toolchains.yml'
---

# Monorepo wiring

- Workspace dependencies use `@lychen/<lib-name>` with `workspace:*` protocol. A TypeScript or Vue
  project declares each `@lychen/*` it imports (sources, CSS, Vite and Vitest configs) in its
  `moon.yml` `dependsOn` and in its `package.json`, and nothing else: `moon sync projects` writes
  the tsconfig references from `dependsOn` (moon 2.6 does not write `package.json`). The
  `lib-deps` workspace check fails on any drift; a dependency that is no import (a Dockerfile, the
  app an E2E suite tests) is allowlisted there with its reason. A third-party import goes in the
  importer's `package.json` too (`catalog:` once another workspace declares it, see [Toolchain
  setup](toolchain.md)), except the root's tools (eslint, prettier, vitest, vue-tsc and their
  plugins)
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
