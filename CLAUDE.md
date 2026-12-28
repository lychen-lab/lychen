# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Lychen is an environmental and agricultural symbiosis platform connecting food producers, consumers, researchers, and local communities. It is a **monorepo managed by [Moonrepo](https://moonrepo.dev/)** with multiple frontend apps and backend APIs organized by domain.

## Conventions

The rules of the repository, for people and agents alike, sit in `docs/conventions/`, one file per
topic. Each one loads by itself when you read or edit a file that its `paths` match (its first
lines), through its link in `.claude/rules/`. **Read it yourself** when you plan, create a first
file or change files from the shell: nothing has loaded it then. Change a rule in its file, never
here, and give a new file its `paths` and its link.

- How to run moon, the tasks every project has, what CI runs and redoes: `docs/conventions/tasks.md`
- Tool versions, `yarn.lock`, the catalog and the Yarn constraints: `docs/conventions/toolchain.md`
- Playwright and PHPUnit: `docs/conventions/testing.md`
- Where a project or a library goes, its moon id and its package name: `docs/conventions/naming-and-placement.md`
- The Vue side: component layers, server state, forms, auth, translations, Vite: `docs/conventions/frontend.md`
- The Symfony side: API Platform, events, fixtures, Mercure, databases, a new API: `docs/conventions/backend.md`
- The TypeScript SDKs, and the client they share: `docs/conventions/api-sdks.md`
- The PHP SDKs, through which an API calls another: `docs/conventions/php-api-sdks.md`
- The front's business libraries, by domain, and the endpoint composables: `docs/conventions/api-front-libs.md`
- Where a dependency is declared, and what moon writes from it: `docs/conventions/monorepo-wiring.md`
- TypeScript, YAML, Prettier, the order of a Vue component: `docs/conventions/code-style.md`

`docs/README.md` indexes every document, with what each one is worth (norm, runbook, proposal…).
`docs/getting-started.md` runs the stack locally and holds the one registry of local ports,
`docs/adding-an-api.md` every step of a new API.

## Repository Structure

Every moon project, with what it is for, its layer, stack and tags, is listed in
[`docs/projects.md`](docs/projects.md), generated from each moon.yml's `project.description` by
`moon run workspace-checks:project-catalogue` (the `project-catalogue` workspace check fails when
it is out of date or a project has no description). The map below gives the folders:

```
/projects          # Applications (the things that run)
  /tera            # Main agricultural platform
    /CLAUDE.md     # Tera's projects and libraries, and what to read before changing them
    /api           # Symfony REST API (PHP). Read docs/tera/architecture.md (DTO resources, voters, uuids) before changing it.
    /app           # Vue 3 SPA (PWA)
    /website       # Static marketing site (SSG)
    /tests-e2e     # Playwright E2E tests
  /espace          # Another domain product (api/app/website, same structure as tera)
    /CLAUDE.md     # Project-specific context, read it before working in this project. It points to docs/espace/architecture.md: what is built (DTO resources, listing lifecycle and moderation, Mercure), then the target Temporal/Novu/Minio design, not implemented yet.
  /flora           # Flora domain (API only)
    /CLAUDE.md     # Flora's projects and libraries, and what to read before changing them
  /funga           # Funga domain, the fungus species (API only)
    /CLAUDE.md     # Funga's projects and libraries, and what to read before changing them
  /myko            # Mushroom cultivation (api/app). Read projects/myko/CLAUDE.md and docs/myko/spec.fr.md first.
  /robust          # Robust, a catalog application (a territory's local actors): its marketing site only (SSG, parked)
  /storybook       # Component workshop (Storybook 10)
  /website         # Main Lychen website (SSG)
  /zitadel         # Self-hosted Zitadel identity provider (Dokploy-deployed)
  /common          # Shared infra: central RabbitMQ, central Mercure hub, mailpit, MCO, lychen-network (README.md: deployed or local only)

/libs              # Reusable libraries
  /css/core        # Tailwind design tokens, and the fonts (emitted by each frontend's Vite build)
  /typescript/     # TypeScript libraries, incl. the API SDKs (<api>-api-sdk), their client (api-client) and the applications catalog (applications: every application's alias and the catalog's types)
  /vue/            # Vue component/composable libraries, incl. each domain's front (business/<domain>/core: its components, forms, labels and constants; business/<domain>/api: its endpoint composables), api-query, the catalog's UI (applications, with the feature lists no frontend shows yet) and drawio (the sites' diagrams, rendered from their diagrams/*.drawio sources)
  /php/            # PHP/Symfony bundles and libraries, the APIs' PHP SDKs (<api>-api-sdk) and their generator's configuration (api-sdk-config)
  /assets/         # Shared brand/content assets per domain (logos, icons) and the catalog's covers (applications), linked into the public/ of `asset` frontends by assets-sync (.moon/tasks/tag-asset.yml)
  /events/         # Example body (JSON) of each event a domain publishes on the bus, read by the tests of its producer and consumers, see its README
  /vite/           # The frontends' Vite configs, called from each vite.config.ts: ssg (defineSsgViteConfig, SSG scaffold), pwa (definePwaViteConfig)
  /caddy/          # Shared Caddyfiles (pwa, ssg, symfony), see its README
  /docker/         # Shared Dockerfiles (frontend image, Symfony APIs' image)

/docs              # Long-form docs (deployment, decisions, audits) and one folder per domain, docs/<domain>/ (tera, espace, myko). README.md is their index and says in which language they are written
  /conventions     # The rules of the repository, listed above

/templates         # `moon generate` templates (api-sdk, php-api-sdk, typescript-lib, vue-lib); no API template (docs/adding-an-api.md)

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

## 1. Own the context

You start each session knowing nothing. What you remember about a library or this code is a guess:
what you read in the repository is a fact.

**Read before you write**, only what the task needs:

1. The `CLAUDE.md` of the product you touch. It is more specific than this file, so it wins
   (Myko's "Never blocked" and its scope rules, for its night agent).
2. The conventions of the topic (above), and the other documents that `docs/README.md` indexes.
3. The `moon.yml` of the project, and the closest existing code that does something similar. Copy
   its pattern.

**Never guess silently.**

- Check that a flag, a method, a config key or a package exists before you use it: installed version,
  `--help`, types, source. Never invent one.
- State the assumptions that change the result.
- If two readings of the request lead to different code, ask, with your recommendation. When nobody
  is there to answer, take the option that is easiest to undo and say so in your report.
- If the request contradicts the code or the docs, say it before you code.

**Keep it simple.**

- Write the least code that solves the request. No option, layer or abstraction that nobody asked for.
- Two or three similar lines are fine. Extract on the third real use.
- No new dependency without a reason, given in your report.

**Make surgical edits.**

- Every changed line serves the request. No renaming, reformatting or refactoring on the way.
- Remove what your change made unused. Report other dead code or bugs, do not fix them.
- If the diff grows well beyond what the request suggests, stop and look for the smaller version.

### Autonomy slider

Pick the level from what a mistake would cost, and move down when in doubt.

| Level      | When                                                                                   | What you do                                                       |
| ---------- | -------------------------------------------------------------------------------------- | ----------------------------------------------------------------- |
| **Tight**  | Auth, permissions, payments, personal data, migrations, events, public API, CI, deploy | Give the plan and the invariants at stake, wait for my agreement  |
| **Normal** | A feature or a fix inside one product (default)                                        | Short plan, then code, check and report                           |
| **Wide**   | Mechanical refactor or optimisation, with an automatic check that proves the result    | Loop alone, in a branch or a git worktree, until the check passes |

A change in `libs/` reaches every product that uses it: list them first. If it breaks an existing
use, treat it as **Tight**.

## 2. Build a loop that proves the work

Work is done when a command proves it, not when the code looks right.

1. **Specify.** Turn the request into criteria that can be checked: "fix the bug" becomes "this test
   reproduces it, then passes".
2. **Red.** For a behaviour change, write the test first and see it fail for the right reason.
3. **Green.** Write the minimum that makes it pass.
4. **Verify**, from the fastest check to the slowest:

   ```bash
   moon run <project>:typecheck           # Frontends and TypeScript libraries
   moon run <project>:lint                # ESLint, or PHPStan for an API
   moon run <project>:format-fix
   moon run <project>:test -- <file>      # The one test, then the whole suite without `-- <file>`
   # Before you hand over: everything the change reaches, the users of a library included
   moon run :lint :test --affected --include-relations --downstream deep
   moon run workspace-checks:lint         # The checks of the whole repository
   ```

   Run tasks through moon, not the tool directly. `moon project <project>` lists the tasks that exist.
   For a screen, also open it and look at it.

5. **Read the diff** (`git diff`) as a strict reviewer would, then fix what you find.

**Never cheat the loop.** The checks are the judge, not the thing to change. Without my agreement, do
not:

- weaken, skip or delete a test, or change its expectation to match the code;
- add an ignore (`@ts-expect-error`, `as any`, `eslint-disable`, `@phpstan-ignore`) or grow a baseline;
- edit the lint, type, test or CI configuration to get a green result;
- edit a generated file by hand (SDKs, lockfiles, catalogues): change its source and regenerate it.

**When it fails**, find the cause before you change anything. After two failed attempts at the same
problem, undo them, then try another hypothesis or tell me what you know. Do not stack patches.

**For an unattended loop**, agree on the contract first: the files you may edit, the files that are
read-only (tests, fixtures, measurement), one metric, and a limit in time or attempts. Commit on
your branch when the metric improves, otherwise revert your own change and note what you learned.

## 3. I orchestrate, you execute

My scarce resource is the time I spend checking. Make every change quick to review.

- **One change, one purpose.** Split large work into steps that each pass the checks alone.
- **Plan first** beyond a few files: goal, files touched, invariants, how it will be verified.
- **Respect boundaries.** A product does not import another product's code. APIs talk through their
  SDKs or events, frontends through the generated SDK.
- **Parallel agents** only on tasks that share no file, each in its own git worktree, with its own
  criteria. Verify the merged result again.
- **Design for agents too.** Prefer a moon task or a documented command to a manual step in a UI.

### Invariants

A passing test does not excuse breaking one of these. If a task requires it, stop and tell me.

- Link accounts and records by a permanent id, never by email, name or label. Two services can hold
  different emails for the same person.
- Authorization is enforced by the API, on every endpoint. Hiding a button is not security.
- A user never sees or changes someone else's data, and a test proves it.
- Webhooks and event consumers can receive the same message twice without harm.
- A migration that already ran is never edited: write a new one.
- No secret in the code, the logs, the fixtures or your messages.

### Needs my explicit request

Deploying, publishing, pushing to the default branch, rewriting shared history, deleting data or
volumes, touching production.

### Your report

Short, in this order:

1. What changed, and why.
2. Proof: the commands you ran and their result. Say plainly what failed or was not run.
3. Assumptions, risks, and where I should look first.

## Keep the knowledge

When a session teaches something the code does not say (a decision, a trap, a rule I had to repeat),
propose the line to add, in the right place:

- a rule for one product: its `CLAUDE.md`;
- a rule for one topic: its file in `docs/conventions/`;
- a rule for every task: this file.

Correct a document that your change makes false, in the same change. If a rule can become a lint
rule, a test or a workspace check, propose that instead: a check is always applied, a sentence is not.
