# Code review

Review-only rules, read by Claude's code review (`/code-review` locally, the managed review on
GitHub) from the default branch: a change to this file applies once it is merged. The project's
rules themselves are in `CLAUDE.md` and `docs/conventions/`; this file says what matters in a
review, not how the code is written.

## What a review is for

Find what breaks, leaks or cannot be rolled back, and what CI cannot see. Read the PR's
description and its linked issue first: check that the change does what they say, and report a
requirement that is missing or done differently. Do not comment on style or naming, nor suggest
refactors the PR did not set out to do.

## Important: fix before merge

- **Security.** An operation that lets through what its API's access model forbids. Each API has
  its own, so judge a change by its API's:
  - tera: voters decide on entities, through `security` (`securityPostDenormalize` on a
    creation); a refused item answers 403 (`docs/tera/architecture.md`). A tera operation without
    them, or a voter that decides on the resource rather than the entity, is a finding.
  - espace and myko: query extensions (`src/Doctrine/QueryExtension`) keep each user to what they
    may see; another's item answers 404, never 403 (`docs/espace/architecture.md`,
    `projects/myko/CLAUDE.md`). Their operations carry no `security`: a new resource holding a
    person's data without its extension, or one that answers 403, is the finding.
  - funga: read-only, for a signed-in user (`projects/funga/CLAUDE.md`).

  In every API: a collection that lists what the user may not see, a route that exposes an int
  id, a Mercure topic published or subscribed without its authorization.

- **Data.** A Doctrine migration that loses data, cannot run on the production database as it is
  (a `NOT NULL` column without a default on a filled table, a rename done as drop and add), or
  whose `down()` does not undo its `up()`. A change of entity mapping without its migration.
- **Contracts between projects.** An event whose payload changes without its example in
  `libs/events/<domain>/` (or a breaking change without a new `.v<n>` type), an API change that
  breaks a committed SDK's callers, fixtures of two APIs that stop agreeing on the frozen ids of
  `libs/php/fixtures`.
- **Behaviour.** A bug the change adds: wrong condition, unhandled state of a workflow, a
  mutation that leaves the Tanstack Query cache stale (its `onSuccess` upkeep), a `mapToRequest`
  that drops or mistypes a field, an error swallowed.
- **Secrets and personal data.** A secret, token or key in the code, a `.env` committed with real
  values, personal data (email, name, Zitadel id with a name) in a log or an error message.
- **Deployment.** A change to a shared Dockerfile, Caddyfile or `.moon/tasks/` file that changes
  what an image runs, without the projects that use it covered by the PR's tests or description.

## Always check

- A new endpoint has tests: functional for what it does, security for who may call it, in a
  suite the QG runs (`docs/conventions/testing.md`).
- A new write goes through an endpoint composable of the API's front lib, never the SDK, and its
  page compares against the constants of its entity's `immutable/`, never SDK values
  (`docs/conventions/api-front-libs.md`).
- Nothing brings the central front model back: no import of `front-model-business` (removed), no
  library of shared entity types under another name, no `mapToModel` or other mapper that only
  copies or renames fields. A component declares the fields it reads in its own props
  (`docs/conventions/api-front-libs.md`).
- A new user-facing string has its `fr-FR` and `en-US` entries.
- A rule the PR changes is changed in its document under `docs/` too.

## Skip

CI already fails on these, do not report them: formatting (Prettier, php-cs-fixer), ESLint,
PHPStan and its baseline, types (vue-tsc), the workspace checks of `tools/workspace-checks/checks/`
(dependencies, library paths, event examples, locale parity, PHPUnit suites, project catalogue,
Yarn constraints, deploy dependencies, dates in UTC), the PR title and the Myko agent's scope.

One exception, a deliberate double check: report an import of `front-model-business`, or of an SDK
outside its front lib, even though the QG should fail on it.

Do not review generated or locked files: `libs/*/*-api-sdk/generated/`, `yarn.lock`,
`composer.lock`, `symfony.lock`, `docs/projects.md`, `CHANGELOG.md`, `phpstan-baseline.neon`,
`.moon/hooks/`.

## Nits

At most five, and only where they help the next reader: a misleading name, a comment that says
the wrong thing, dead code the PR adds. None in a PR that only moves or regenerates code.
