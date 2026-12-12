# Contributing

Thanks for your interest in contributing! 💪  
This repository uses [Moonrepo](https://moonrepo.dev).  
Please take a moment to read the guidelines below before submitting your contribution.

## Install Proto

In order to install all you need you have to install [Proto](https://moonrepo.dev/proto)
, Moonrepo’s version manager, to ensure consistent toolchains across all environments. Follow the instruction at this link https://moonrepo.dev/docs/proto/install

Don't forget to setup your $PATH

```bash
export PROTO_HOME="$HOME/.proto"
export PATH="$PROTO_HOME/shims:$PROTO_HOME/bin:$PATH"
```

Then restart your terminal and verify the installation with:

```bash
proto --version
```

Proto automatically installs and manages the correct versions of node, yarn, moon, npm and other tools defined in .prototools. This ensures that everyone in the project uses the same setup, reducing build inconsistencies and environment issues.

## 🧩 Project setup

### 1. Fork and clone

Fork this repository and clone it locally:

```bash
git clone https://github.com/<your-username>/<repo-name>.git
cd <repo-name>
```

### 2. Install tools

Run

```bash
proto install
```

## 🌿 Branch and commit conventions

Branch naming

Use clear, descriptive branch names:

```cpp
<issue-id>-<short-description>
<scope>/<short-description>
```

## Working on project

```bash
moon run <project-id>:dev
```

## Documentation language

The repository's documentation is in English: the `CLAUDE.md` files, `docs/` and the READMEs.
Where two versions of a document exist, the English one prevails.

- A French translation of an English document may sit next to it as `<name>.fr.md`
  (`docs/espace/architecture.fr.md`, `projects/espace/CLAUDE.fr.md`). Its first lines say that it
  is a translation and that the English version prevails. Change the English version first, then
  the translation.
- A product spec owned by the product owner may be written in French, as
  `docs/<product>/spec.fr.md` (`docs/myko/spec.fr.md`).
- Two older documents stay in French: `docs/decouple-apis-from-frontends.md`, which opens with an
  English summary of its decision, and `projects/common/mco/README.md`, the guide of the
  PostgreSQL MCO demo.

## 📦 Creating a new library

New TypeScript and Vue libraries can be scaffolded with the Moon generator:

```bash
moon generate typescript-lib
moon generate vue-lib
```

You will be prompted for the library name (without the `typescript-` / `vue-` prefix) and a one-line description, its `moon.yml`'s `project.description`; `typescript-lib` also asks whether it is a domain library (`typescript-<domain>`, which arrives with `projects/<domain>`), and `vue-lib` whether it renders text (no by default), which scaffolds an `i18n/` folder to move next to its first component that does: a French map and an English one typed from it (`satisfies typeof frFr`). A domain library's `constants/App.ts` reads its `APP_ALIAS` from the applications catalog (`typescript-applications`), so add the domain to `APPLICATION_ALIAS` (`libs/typescript/applications/constants/ApplicationAlias.ts`) first: the new library does not typecheck until it is there. The library is created in `libs/typescript/<name>` or `libs/vue/<name>` with the standard `package.json`, `moon.yml` and `tsconfig.json`, in the frontend stack (`stack: frontend`), so it gets the `lint`, `format`, `typecheck` and `test` tasks of `.moon/tasks/frontend.yml`. TypeScript project references are synced automatically by Moon: the first Moon task adds the library to the root `tsconfig.json` and installs it, which adds it to `yarn.lock`. Commit both with the library, since CI installs with an immutable lockfile, and regenerate the project catalogue, `docs/projects.md`, with `moon run workspace-checks:project-catalogue` (the `project-catalogue` workspace check fails until it lists the library).
