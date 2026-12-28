---
paths:
  - '.prototools'
  - '.moon/toolchains.yml'
  - '**/package.json'
  - '.yarnrc.yml'
  - 'yarn.config.cjs'
---

# Toolchain setup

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
(`projects/*`, `projects/*/*`, `libs/*/*`, `libs/*/*/*`, `libs/*/*/*/*`, `tools/*`,
`.github/scripts`): a workspace elsewhere needs its glob.
