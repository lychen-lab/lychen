# Contributing

Thanks for your interest in contributing! 💪  
This repository uses [Moonrepo](https://moonrepo.dev).  
Please take a moment to read the guidelines below before submitting your contribution.

Every document is in [the index](docs/README.md): the rules the code follows are in
[`docs/conventions/`](docs/README.md#conventions).

## 🧩 Project setup

### 1. Fork and clone

Fork this repository and clone it locally:

```bash
git clone https://github.com/<your-username>/<repo-name>.git
cd <repo-name>
```

### 2. Install and run

[Getting started](docs/getting-started.md) goes from the clone to a running application: the tools
(proto, Docker), the shared services, an API, its fixtures and its app.

## 🌿 Branch and commit conventions

Branch naming

Use clear, descriptive branch names:

```cpp
<issue-id>-<short-description>
<scope>/<short-description>
```

## ✅ Before opening a PR

- **Its title is a [Conventional Commit](https://www.conventionalcommits.org)**, as
  `fix(tera-app): correct locale fallback`. PRs are squash-merged: the title becomes the commit
  that the version and the changelog are computed from. The check `PR | Title lint` lists the types.
- **`QG | Gate` is green.** It sums up the static checks and the tests of every project that the PR
  affects. They run the same way locally: the tasks `lint`, `format` and `test` of a project
  (`moon run <project>:lint`, [tasks](docs/conventions/tasks.md),
  [testing](docs/conventions/testing.md)), and `moon run workspace-checks:lint` for the checks of
  the whole repository.
- **No PHPStan baseline grows.** Fix a new error, never add it to `phpstan-baseline.neon`; fixing an
  old one means deleting its entry ([tasks](docs/conventions/tasks.md)).
- **`yarn.lock` is committed and deduplicated** when a dependency changes: `yarn install`, then
  `yarn dedupe`. The CI installs with an immutable lockfile
  ([toolchain](docs/conventions/toolchain.md)).
- **PHP is formatted**: `moon run <project>:format-fix`. The pre-commit hook formats and lints the
  other projects, but skips the PHP ones.
- **The documents follow**: the rule, the guide or the port that the PR changes, and
  [the index](docs/README.md) for a new one. They are
  [in English](docs/README.md#language).

## 📦 Creating a new library

New TypeScript and Vue libraries can be scaffolded with the Moon generator:

```bash
moon generate typescript-lib
moon generate vue-lib
```

You will be prompted for the library name (without the `typescript-` / `vue-` prefix) and a one-line description, its `moon.yml`'s `project.description`; `typescript-lib` also asks whether it is a domain library (`typescript-<domain>`, which arrives with `projects/<domain>`), and `vue-lib` whether it renders text (no by default), which scaffolds an `i18n/` folder to move next to its first component that does: a French map and an English one typed from it (`satisfies typeof frFr`). A domain library's `constants/App.ts` reads its `APP_ALIAS` from the applications catalog (`typescript-applications`), so add the domain to `APPLICATION_ALIAS` (`libs/typescript/applications/constants/ApplicationAlias.ts`) first: the new library does not typecheck until it is there. The library is created in `libs/typescript/<name>` or `libs/vue/<name>` (a domain's front, `libs/vue/business/<domain>/<api|core>`, has no generator: copy another domain's, see [its norm](docs/conventions/api-front-libs.md)) with the standard `package.json`, `moon.yml` and `tsconfig.json`, in the frontend stack (`stack: frontend`), so it gets the `lint`, `format`, `typecheck` and `test` tasks of `.moon/tasks/frontend.yml`. TypeScript project references are synced automatically by Moon: the first Moon task adds the library to the root `tsconfig.json` and installs it, which adds it to `yarn.lock`. Commit both with the library, since CI installs with an immutable lockfile, and regenerate the project catalogue, `docs/projects.md`, with `moon run workspace-checks:project-catalogue` (the `project-catalogue` workspace check fails until it lists the library).
