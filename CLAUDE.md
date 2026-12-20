# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Lychen is an environmental and agricultural symbiosis platform connecting food producers, consumers, researchers, and local communities. It is a **monorepo managed by [Moonrepo](https://moonrepo.dev/)** with multiple frontend apps and backend APIs organized by domain.

## Conventions

The rules of the repository, for people and agents alike, sit in `docs/conventions/`, one file per
topic: change a rule in its file, never here. Claude Code reads the ones every task needs through
their import below:

- Where the tool versions are pinned, `yarn.lock`, the catalog and the Yarn constraints: @docs/conventions/toolchain.md
- Playwright and PHPUnit: @docs/conventions/testing.md
- Where a project or a library goes, its moon id and its package name: @docs/conventions/naming-and-placement.md
- Where a dependency is declared, and what moon writes from it: @docs/conventions/monorepo-wiring.md
- Where the code style is configured, and the types of props and emits: @docs/conventions/code-style.md

The others load only for the files they rule, through a rule of `.claude/rules/` that imports them
(its `paths`): `tasks.md` (moon tasks, CI, images, the pre-commit hook), `frontend.md`,
`api-front-libs.md` and `backend.md`. The two on the API SDKs load through a skill
([API SDKs](#api-sdks)). A new file gets an import here or a rule there. Always (a summary of
`tasks.md` and `frontend.md`: change a rule there first, then here):

- Run a task with `moon run <project-id>:<task>`, or `moon run :<task>` for every project: moon
  2.6 has no `moon <project-id>:<task>` shorthand.
- The pre-commit hook skips PHP projects: run `moon run <project>:format-fix` by hand. Never set
  php-cs-fixer rules or paths on the command line, and never edit `.moon/hooks/` (moon writes it).
- PHPStan debt is frozen in each API's `phpstan-baseline.neon`: new code passes clean, and the
  baseline never grows. A PR needs the `QG | Gate` check green.
- The `myko/` branch prefix belongs to Myko's night agent: never use it for other work.
- Vue: Composition API with `<script setup lang="ts">`, no Options API.

`docs/README.md` indexes every document, with what each one is worth (norm, runbook, proposal…).
`docs/getting-started.md` runs the stack locally and holds the one registry of local ports,
`docs/adding-an-api.md` every step of a new API.

### API SDKs

Each API has a TypeScript SDK (`libs/typescript/<api>-api-sdk`) and a PHP SDK
(`libs/php/<api>-api-sdk`), generated from its OpenAPI spec. Read the `api-sdks` skill
(`.claude/skills/api-sdks/SKILL.md`) before generating, scaffolding or changing one, or making an
API call another. Always (a summary of `docs/conventions/api-sdks.md`, `php-api-sdks.md` and
`api-front-libs.md`: change a rule there first, then here):

- Never edit an SDK's `generated/`. Change the generator only in `libs/typescript/api-sdk-config`
  / `libs/php/api-sdk-config`, and a client default only in `libs/typescript/api-client`, never in
  one SDK or one `use<Api>Api()`.
- An API calls another only through that API's PHP SDK, never by hand-written HTTP. The frontends
  never call an SDK (`docs/conventions/api-front-libs.md`).
- A caller reads an API error's body with `readApiStatus(error)`, `readApiViolations(error)` /
  `readApiFieldErrors(error, byCode)` (`libs/typescript/api-client`), never from the message.

## Required reading

Before working on a product, its libraries included, read its `CLAUDE.md` when it has one
(`projects/<product>/CLAUDE.md`: its projects and libraries), and:

- `projects/tera`: `docs/tera/architecture.md` (DTO resources, voters, uuids) before changing the
  API.
- `projects/espace`: `docs/espace/architecture.md`, in full: what is built (DTO resources, listing
  lifecycle and moderation, Mercure), then the target Temporal/Novu/Minio design, not implemented
  yet.
- `projects/myko`: `docs/myko/spec.fr.md` first.
- `projects/flora`: the READMEs its `CLAUDE.md` lists (the APIs' shared conventions, its events).
- `projects/funga`: the README its `CLAUDE.md` lists (the APIs' shared conventions).
- `projects/common`, the shared services: its `README.md` (which are deployed, which only run
  locally).

Every moon project, with what it is for, its layer, stack and tags, is listed in
[`docs/projects.md`](docs/projects.md), generated from each moon.yml's `project.description` by
`moon run workspace-checks:project-catalogue` (the `project-catalogue` workspace check fails when
it is out of date or a project has no description).
