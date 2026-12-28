# CLAUDE.md

Lychen connects food producers, consumers, researchers and local communities. One repository, run by
[moon](https://moonrepo.dev): Vue 3 applications and websites, Symfony APIs, and the libraries they
share.

## Where the rules are

- **A product's rules**: `projects/<product>/CLAUDE.md` (tera, espace, flora, funga, myko). It loads
  when you read a file of that folder and wins over this file. Its libraries sit elsewhere
  (`libs/vue/business/<product>`, `libs/typescript/<product>*`): read it yourself before you change
  them.
- **A topic's rules**: `docs/conventions/`. Each file loads when you read a file that its `paths`
  match, through its link in `.claude/rules/`. Read it yourself before you create a first file,
  change files from the shell, or plan:
  - [tasks.md](docs/conventions/tasks.md): the tasks of moon, the pre-commit hook, what a PR must
    pass
  - [ci-and-images.md](docs/conventions/ci-and-images.md): moon's task files, what a change reruns,
    the Docker images, Caddy
  - [toolchain.md](docs/conventions/toolchain.md): tool versions, `yarn.lock`, the catalog
  - [monorepo-wiring.md](docs/conventions/monorepo-wiring.md): where a dependency is declared
  - [naming-and-placement.md](docs/conventions/naming-and-placement.md): where a project or a
    library goes, its moon id, its package name
  - [frontend.md](docs/conventions/frontend.md): component layers, forms, auth, translations, Vite
  - [api-front-libs.md](docs/conventions/api-front-libs.md): the endpoint composables, server state
  - [backend.md](docs/conventions/backend.md): API resources, access, events, fixtures
  - [api-sdks.md](docs/conventions/api-sdks.md) and
    [php-api-sdks.md](docs/conventions/php-api-sdks.md): the generated clients
  - [testing.md](docs/conventions/testing.md): Vitest, Playwright, PHPUnit
  - [code-style.md](docs/conventions/code-style.md): what ESLint and Prettier enforce that surprises
- **Everything else**: [`docs/README.md`](docs/README.md) indexes every document and says what each
  is worth (a proposal is never a rule). [`docs/projects.md`](docs/projects.md) lists every moon
  project, with what it is for.

## Commands

Run tasks through moon, never the tool itself: `moon run <project>:<task>`. `moon project <project>`
lists the tasks that exist.

```bash
# A Vue or TypeScript project. lint runs the typecheck first
moon run <project>:format-fix
moon run <project>:lint
moon run <project>:test -- <file>            # Path from the project's root. Without it, every test

# An API, in Docker: start its stack once. It has no typecheck
moon run <domain>-api:dev
moon run <domain>-api:format-fix
moon run <domain>-api:lint
moon run <domain>-api:test -- tests/<file>

# Before you hand over: everything the branch reaches, then the checks of the whole repository
moon run :lint :test --affected --base origin/main --include-relations --downstream deep
moon run workspace-checks:lint
```

Without `--base origin/main`, `--affected` sees no commit: it checks nothing, and succeeds.

## Traps

- A frontend calls an API through its endpoint composables (`libs/vue/business/<api>/api`), never
  through the SDK: ESLint refuses the import. An API calls another through its PHP SDK or an event.
- Never edit a generated file, change its source and run its command: the SDKs' `generated/`
  (`<sdk>:generate-api`), `docs/projects.md` (`workspace-checks:project-catalogue`), a lockfile
  (`yarn install`, `composer update <package>`), `config/reference.php` (Symfony), `CHANGELOG.md`
  (release-please). `.claude/settings.json` refuses the edit.
- `uuid` is the only identifier outside a database: `id` never leaves the API.
- An API exposes DTOs, never its entities. Flora's catalogue still exposes entities: do not copy it.
- The pre-commit hook formats and lints the frontend stack, not PHP: run `format-fix` on an API or a
  PHP library yourself.
- A branch name starts with `myko/` for Myko's night agent only: the CI then limits what it may
  change.
- A change in `libs/` reaches every product that uses it: list them first
  (`git grep -lw '<library id>' -- '*moon.yml'`). The branch-wide command above runs their checks.

## How I want you to work

**Before you write.** Copy the pattern of the closest existing code. State the assumptions that
change the result. If two readings of my request lead to different code, or if it contradicts the
code or the docs, ask, with your recommendation. When nobody is there to answer, take the option
that is easiest to undo and say so in your report.

**How much autonomy.** Pick the level from what a mistake would cost, and move down when in doubt:

| Level      | When                                                                                | What you do                                                       |
| ---------- | ----------------------------------------------------------------------------------- | ----------------------------------------------------------------- |
| **Tight**  | Auth, permissions, personal data, migrations, events, public API, CI, deploy        | Give the plan and the invariants at stake, wait for my agreement  |
| **Normal** | A feature or a fix inside one product (default)                                     | Short plan, then code, check and report                           |
| **Wide**   | Mechanical refactor or optimisation, with an automatic check that proves the result | Work alone, in a branch or a git worktree, until the check passes |

A change to a library that breaks an existing use is **Tight**.

**One change, one purpose.** Every changed line serves the request. Remove what your change made
unused; report other dead code or bugs, do not fix them. A new dependency needs a reason, in your
report.

**Prove it.** For a behaviour change, write the test first and see it fail for the right reason. For
a screen, open it and look at it. The checks are the judge, not the thing to change. Without my
agreement, do not:

- weaken, skip or delete a test, or change its expectation to match the code;
- add an ignore (`@ts-expect-error`, `as any`, `eslint-disable`, `@phpstan-ignore`) or grow a
  baseline;
- edit the lint, type, test or CI configuration to get a green result.

After two failed attempts at the same problem, undo them, then try another hypothesis or tell me
what you know.

**Ask me first**, explicitly: deploying, publishing, pushing to the default branch, rewriting shared
history, deleting data or volumes, touching production.

**Your report**, short: what changed and why; the commands you ran and their result, with what
failed or was not run; your assumptions, the risks, and where I should look first.

## Invariants

A passing test does not excuse breaking one of these. If a task requires it, stop and tell me.

- Link accounts and records by a permanent id, never by email, name or label. Two services can hold
  different emails for the same person.
- Authorization is enforced by the API, on every endpoint. Hiding a button is not security.
- A user never sees or changes someone else's data, and a test proves it.
- An event consumer can receive the same message twice without harm.
- A migration that already ran is never edited: write a new one.
- No secret in the code, the logs, the fixtures or your messages. This repository is public.

## Keep the knowledge

When a session teaches something the code does not say (a decision, a trap, a rule I had to repeat),
propose the line to add: in the product's `CLAUDE.md`, in the topic's file in `docs/conventions/`,
or here when it holds for every task. If a rule can become a lint rule, a test or a workspace check,
propose that instead: a check is always applied, a sentence is not. Correct a document that your
change makes false, in the same change.
