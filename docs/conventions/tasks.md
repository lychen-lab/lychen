---
paths:
  - '**/moon.yml'
  - '.moon/**'
  - '.github/**'
  - 'tools/**'
  - '**/phpstan*.neon'
  - '.php-cs-fixer.php'
---

# Common task interface

All tasks run through Moon. Use `moon run <project-id>:<task>`, or `moon run :<task>` (colon
prefix) for workspace-wide tasks: moon 2.6 has no `moon <project-id>:<task>` shorthand.

Every project implements the same task names, whatever its stack, so CI never needs to know
which stack a project uses. A project only defines the tasks that apply to it: `moon project <id>`
lists them. The assets, Caddy, Docker and event projects, and `css-core`, have none of these.

| Task                    | Vue / TypeScript                                       | Symfony API                                                  | PHP library          |
| ----------------------- | ------------------------------------------------------ | ------------------------------------------------------------ | -------------------- |
| `dev`                   | The applications: `yarn dev`                           | `up` + mailpit, Mercure, RabbitMQ                            | —                    |
| `lint`                  | ESLint, after `typecheck` (vue-tsc)                    | `doctrine:schema:validate`, the baseline guard, then PHPStan | —, see PHPStan below |
| `lint-fix`              | ESLint                                                 | —                                                            | —                    |
| `format` / `format-fix` | Prettier                                               | php-cs-fixer                                                 | php-cs-fixer         |
| `test`                  | Vitest                                                 | Every PHPUnit testsuite, local only                          | —                    |
| `test-functional`       | —                                                      | PHPUnit testsuites `functional` and `unit`                   | —                    |
| `test-security`         | —                                                      | PHPUnit testsuite `security`                                 | —                    |
| `test-e2e`              | Playwright, in a `tests-e2e` project                   | —                                                            | —                    |
| `build`                 | The applications: `yarn build`                         | —                                                            | —                    |
| `docker-build`          | The deployed applications' image                       | Production image                                             | —                    |
| `docker-push`           | The same, multi-platform, pushed to ghcr by deploy.yml | The same                                                     | —                    |
| `audit`                 | Every workspace at once: `workspace-checks:audit`      | `composer audit`                                             | —                    |

A local compose service (`projects/common/*`) has `up`, `down` and `dev` only. Everything PHP runs
in Docker. How the task files, the CI and the images are built: [ci-and-images.md](ci-and-images.md).

```bash
moon run tera-app:dev        # Start dev server for a project
moon run storybook:dev       # Component workshop
moon run :build              # Build all projects
moon run :lint               # Check all projects
moon run :format-fix         # Auto-fix formatting
moon run tera-api:lint       # PHPStan (and schema validation) for one API

# Everything a branch reaches, the users of a changed library included
moon run :lint :test --affected --base origin/main --include-relations --downstream deep
```

`--affected` alone only sees the uncommitted changes: once the work is committed it checks nothing,
and still succeeds. `--base origin/main` adds the commits of the branch.

The pre-commit hook (`.moon/scripts/pre-commit-fix.sh`, `vcs.hooks` in `.moon/workspace.yml`) runs
`format-fix` and `lint-fix` on the projects that the whole working tree affects, then stages again,
whole, the files that were staged: a file staged in part (`git add -p`) is committed entire. It
skips PHP projects (their fixer needs Docker): run `moon run <project>:format-fix` by hand. No
project holds the root's files, `docs/`, `.moon/` or the workflows, so nothing formats them: run
`yarn prettier --write <file>` on a document you change.
moon writes the hook files in `.moon/hooks/` from `vcs.hooks`: never edit them.

PHP has one code style for the whole monorepo, as ESLint and Prettier do: `/.php-cs-fixer.php`,
which `.moon/scripts/php-cs-fixer.sh` runs from php-cs-fixer's official image. VSCode formats PHP on
save with the same script. Never set rules or paths on the command line, only in the root config.

## What a PR must pass

The `QG | Gate` check sums up the QG workflow: the static checks (`lint`, `format`, `audit`, `build`
and `docker-build`), then the tests (`test`, `test-functional`, `test-security`, `test-e2e`), each
with `moon ci`. The PR's title must be a Conventional Commit (`PR | Title lint`). A PR from a
`myko/` branch, the prefix of Myko's night agent (never use it for other work), also fails when it
changes a file outside `projects/myko/agent-scope.json`.

PHPStan runs without debt: every API's `phpstan-baseline.neon` is empty, and `lint` fails on a
baseline that grows. Fix a new error, never add it there.

Repository-wide checks (no file over 1 MiB…) live in `tools/workspace-checks/checks/`, one
module each, and run as `workspace-checks:lint` in the QG's Lint job, on every PR. To add one,
add a `checks/<name>.mjs` (interface in `run.mjs`): the task's inputs already cover the whole
workspace.

A PHP library (`libs/php/*`) has no PHPStan config of its own: one API analyses it, under its
level and baseline, its `phpstan.dist.neon` listing the library's code through
`vendor/lychen/<lib>/` (lychen/config: espace-api, lychen/model: tera-api, the other libraries:
flora-api; the SDKs' `generated/` code: none). A new library goes in the `paths` of one API that
depends on it, one that uses its traits if it has any (PHPStan analyses a trait only through the
classes that use it): the `php-libraries-analysed` workspace check fails on a library that no
API, or more than one, analyses. A library commits no `composer.lock`
(`libs/php/api-sdk-config`'s, the JanePHP pin, is a configuration's, not a library's).
