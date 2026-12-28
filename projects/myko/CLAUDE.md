# CLAUDE.md · myko

This file complements the monorepo root `CLAUDE.md`. It applies to all work on Myko: `projects/myko/`
(`api`, `app`) and the Myko libraries listed below.

Myko is Lychen's mushroom cultivation product. Version 0 tracks mushroom logs (bûches): their
inoculation, their journal and their weighed harvests. Read the functional spec,
[`docs/myko/spec.fr.md`](../../docs/myko/spec.fr.md) (French), before implementing anything: it is
the source of truth for what the app does. This file is the source of truth for how it is built.

## Projects and libraries

| What | Path | Moon id | Package |
| --- | --- | --- | --- |
| API (Symfony + API Platform) | `projects/myko/api` | `myko-api` | |
| App (Vue 3 PWA) | `projects/myko/app` | `myko-app` | `@lychen/myko-app` |
| API SDK (generated) | `libs/typescript/myko-api-sdk` | `typescript-myko-api-sdk` | `@lychen/typescript-myko-api-sdk` |
| PHP API SDK (generated, for the APIs that call Myko) | `libs/php/myko-api-sdk` | `lychen-php-myko-api-sdk` | `lychen/myko-api-sdk` |
| API front lib (endpoint composables) | `libs/vue/business/myko/api` | `vue-business-myko-api` | `@lychen/vue-business-myko-api` |
| Domain components | `libs/vue/business/myko/core` (exists) | `vue-business-myko-core` | `@lychen/vue-business-myko-core` |
| Domain logic and reference data | `libs/typescript/myko` (exists) | `typescript-myko` | `@lychen/typescript-myko` |
| Brand assets | `libs/assets/myko` (exists) | `assets-myko` | |
| End-to-end tests (Playwright, fake login, mocked API) | `projects/myko/tests-e2e` | `myko-tests-e2e` | `@lychen/myko-tests-e2e` |

Local ports: the registry of every project's, in
[`docs/getting-started.md`](../../docs/getting-started.md#local-ports).

Demo data, for local runs only, from `projects/myko/api`:
`docker compose -p myko-api run --rm api bin/console foundry:load-fixtures demo --append`.

## What to copy

- **API**: `projects/flora/api` is the reference. Plain Doctrine entities extending
  `AbstractIdOrmAndUuidApiIdentified` with the created/updated traits; the API representation in
  `src/Api/Resource/<Name>/` with its input DTOs (`Dto/<Name>Post`, `Dto/<Name>Patch`) and the
  object mapper; uuids in URLs, the int id never leaves the database; Foundry factories and stories;
  functional tests on `Lychen\Test\AbstractApiTestCase`; workflows in `src/Workflow/<Name>/` and
  `config/packages/workflow/`.
- **Current user**: a `Person` entity extending `AbstractZitadelUser`, as
  `projects/espace/api/src/Entity/Person.php`.
- **Ownership**: as Tera's `Land`. A Doctrine listener sets the owner on creation
  (`LandLinkOwnerListener`), query extensions filter collections and items by owner
  (`LandRequestExtension`), voters guard writes.
- **App**: `projects/espace/app` (`views/<name>/View.vue` with its `i18n/` folder, `router/`,
  `layouts/`). Endpoint composables: `libs/vue/business/espace/api`
  (see [`docs/conventions/api-front-libs.md`](../../docs/conventions/api-front-libs.md)). A component
  declares the data it needs: there is no central model.

## Glossary

Code is in English, the UI in French first. Never name a mushroom log `Log` alone: it clashes with
logging everywhere.

| French (UI) | Code | API resource |
| --- | --- | --- |
| Zone | `Zone` | `/api/zones` |
| Bûche | `MushroomLog` | `/api/mushroom_logs` |
| Essence de bois | `WoodSpecies` | `/api/wood_species` (read-only reference) |
| Espèce de champignon | `FungusSpecies` | `/api/fungus_species` (read-only reference) |
| Souche | `Strain` | `/api/strains` |
| Inoculation | `Inoculation` | `/api/inoculations` |
| Entrée de journal | `JournalEntry` | `/api/journal_entries` |
| Récolte | `Harvest` | `/api/harvests` |
| Statistiques de récolte | `HarvestStat` | `/api/harvest_stats` (read-only, computed) |

## Data model v0

- `Person`: the Zitadel user.
- `Zone`: `name` (required, max 255), `description` (nullable text), `owner` (Person, set by the
  listener, never part of an input). Deleting a zone that holds logs is rejected (409).
- `WoodSpecies`, `FungusSpecies`: reference data, seeded by a migration (the stories seed the same
  rows for tests and the demo), read-only through the API. `code` (unique slug, e.g. `oak`,
  `shiitake`) and `scientificName` (e.g. `Quercus`, `Lentinula edodes`). No translated names in the
  database: the app translates `code` with i18n. The seeded codes and scientific names are listed
  once, in `libs/typescript/myko/constants/` (`FungusSpecies.ts`, `WoodSpecies.ts`): the API's story
  seeds exactly those, and `useSpeciesLabels` (`libs/vue/business/myko/core`) translates them to fr-FR and en-US.
  A species the story does not know has no translation: the app falls back to its scientific name,
  then to its code. Adding a species means adding it to the constants, to the story, to both locale
  files and to a new migration, which is what production runs.
- `Strain`: `fungusSpecies` (required), `name` (required, e.g. `M3782`), `supplier` (nullable),
  `notes` (nullable), `owner`. Deleting a strain that an inoculation uses is rejected (409).
- `MushroomLog`: `zone` (required, owned by the same person), `label` (required, unique per owner,
  e.g. `B-012`; an exact match, so `b-012` is another label), `woodSpecies` (nullable), `cutAt`
  (date, nullable), `diameterCm` and `lengthCm` (nullable positive ints), `notes` (nullable),
  `state` (workflow marking). A log belongs to the owner of its zone: no separate owner column,
  filter through the zone. Deleting a log deletes its inoculation, journal entries and harvests.
- `Inoculation`: `mushroomLog` (unique: one per log in v0), `strain` (required, same owner),
  `inoculatedAt` (date, required, not in the future), `method` (`dowels` | `sawdust` | `other`),
  `quantity` (nullable positive int), `notes` (nullable).
- `JournalEntry`: `mushroomLog`, `occurredAt` (datetime, an instant: the offset a client sends
  places it and is not kept; defaults to now), `kind` (`note` | `observation` | `soaking` |
  `watering` | `moving` | `treatment` | `other` | `state_change`), `text` (required for `note` and
  `observation`, optional otherwise). `state_change` entries are written by the API only, on every
  workflow transition, and are read-only (a PATCH or a DELETE on one is a 422). An entry stays in
  its log and keeps its kind: a non-null `kind` in a PATCH is a 422.
- `Harvest`: `mushroomLog`, `harvestedAt` (date, required, not in the future), `weightGrams` (int,
  1 to 1 000 000), `notes` (nullable).

## Log lifecycle

Symfony Workflow `mushroom_log_lifecycle`, a state machine on `MushroomLog::$state`:

| Transition | From | To | Triggered by |
| --- | --- | --- | --- |
| `inoculate` | `prepared` | `incubating` | the API, when an Inoculation is created |
| `cancel_inoculation` | `incubating` | `prepared` | the API, when the Inoculation is deleted |
| `start_fruiting` | `incubating` | `fruiting` | an exposed endpoint, or the API on the first Harvest |
| `retire` | `prepared`, `incubating`, `fruiting` | `retired` | an exposed endpoint |

A Harvest on a `prepared` or `retired` log is rejected (422). Deleting the Inoculation of a
`fruiting` or `retired` log is rejected. Every applied transition records a `state_change`
JournalEntry (`from → to` in its text, with the English state codes: the app translates them).
`start_fruiting` and `retire` are `PATCH /api/mushroom_logs/{uuid}/<transition>` with no body, as
in Flora.

## Security

- Every endpoint requires an authenticated user, except `/api/docs`.
- A person only sees and changes their own data. Another person's item answers 404, never 403, so
  that its existence does not leak. Relations are checked too: a log cannot be put in someone
  else's zone, an inoculation cannot use someone else's strain (a 422 on that field, never a 404).
  An `owner` in a request body is ignored.
- Reference data is readable by any authenticated user and never writable through the API.
- Every resource ships with tests in `tests/Security` that prove the isolation between two persons.

## API conventions

- Filters: `mushroom_logs?zone=&state=&woodSpecies=&inoculation.strain.fungusSpecies=&label=`
  (label is partial), `journal_entries?mushroomLog=&kind=`,
  `harvests?mushroomLog=&harvestedAt[after]=&harvestedAt[before]=`.
- Default order: logs by `label` ascending, journal entries by `occurredAt` descending, harvests by
  `harvestedAt` descending.
- `GET /api/harvest_stats?groupBy=mushroomLog|strain|fungusSpecies|woodSpecies|zone|month&from=&to=`
  gives `[{ key, label, totalGrams, harvestCount }]`, from an API Platform provider, scoped to the
  current person. A harvest whose log has no strain, species or wood species (as grouped) falls in
  the group `key: null`, `label: null` (the app writes "Non renseigné"); a species' label is its
  `code`.
- A log's timeline is not an endpoint: the app merges its inoculation, journal entries and
  harvests (`useMushroomLogTimeline` in `vue-business-myko-api`), with the pure
  `buildMushroomLogTimeline` (`typescript-myko/timeline/mushroomLogTimeline.ts`).

## App conventions

- Mobile first: design at 390 px wide, usable with one hand. Bottom navigation: Accueil, Bûches,
  Scanner, Stats, Plus.
- Routes: `/`, `/logs`, `/logs/new`, `/logs/new-batch`, `/logs/:uuid`, `/logs/:uuid/edit`,
  `/l/:uuid` (QR entry point, redirects to `/logs/:uuid`), `/zones`, `/zones/new`,
  `/zones/:uuid/edit`, `/strains`, `/strains/new`, `/strains/:uuid/edit`, `/labels`, `/scan`,
  `/stats`, `/more`, `/sign-in`. Every route needs a signed-in user, except `/sign-in`.
- **The QR code content is `<app origin>/l/<log uuid>` and must never change**: labels are printed,
  and will later be engraved on steel. One function writes it, one reads it, a test pins it. In a
  production build the origin comes from `VITE_MYKO_APP_URL` only, never from wherever the app
  happens to run, and the app is served at the root of its domain.
- Forms use the repository's form stack, as Tera's (`libs/vue/business/tera/core/land/forms/`): a zod
  schema, TanStack Form's `useForm` (the schema as its `validators.onChange`, parsed again in
  `onSubmit` to give the input), the `components-core/form` fields inside its `<Form :form>`. A
  form emits its input; the screen adds the log it applies to, calls the endpoint and shows its
  errors. The API has the last word.
- Days are read and written in local time (`YYYY-MM-DD`), never through `toISOString()`.
- A list keeps its filters in the URL, typed with the SDK's query type.
- Every screen titles the page, as `<screen> · Myko`.
- Touch targets are 44 px high at least (`touch.css`) and text meets WCAG AA contrast.
- Every string in `fr-FR` (default) and `en-US`, in the view's `i18n/` folder, as in Espace. Each
  `en-US` file is typed from its `fr-FR` (`satisfies typeof frFr`), so a missing key fails the
  type check.
- Reuse `components-core` and `components-app` before writing a component.
  Myko-specific components go in `libs/vue/business/myko/core`.
- Quick entries (journal, harvest, inoculation, transitions) open in a bottom sheet: three taps at
  most for a common entry.

## Scope rules for agents

Myko is built from the GitHub issues labelled `myko` (milestone "Myko v0", one issue per ticket
M01, M02…), mostly by a night agent that merges its own PRs. To keep that safe:

- Open every PR from a `myko/<ticket>` branch: QG's `Scope | Myko agent` job only checks the PRs
  of that prefix.
- Change only what [`agent-scope.json`](agent-scope.json) allows, as on the base branch (it lists
  the exact globs). Its `paths` are Myko's own files: this project, the Myko libraries above and
  `docs/myko/`, plus `yarn.lock`. Its `additionsOnly` take added lines only, even under `paths`:
  the shared registration files (the root `tsconfig.json` and `CLAUDE.md`, RabbitMQ's
  `subscriptions.conf`) and the spec. Check before pushing:
  `node .github/scripts/agent-scope.mjs projects/myko/agent-scope.json origin/main`.
- The check sees paths and removed lines, not what a line says: a `yarn.lock` change still comes
  only from new Myko workspaces or new dependencies, and a line added to a shared file is a Myko
  line (a reference, a subscription). Once merged, a `yarn.lock` change redeploys every deployed
  frontend, those of the other products included.
- A new npm dependency stays within the scope in two cases: the package is already in the
  `catalog` of the root `.yarnrc.yml` (write `"<package>": "catalog:"`), or the workspace that
  adds it is the only one of the monorepo to declare it (write its range). Otherwise
  `workspace-checks:lint` requires a catalog line in `.yarnrc.yml`, outside the scope: leave the
  PR open for Nathan.
- Any other change to existing shared code (components-core, api-client, PHP libraries, other
  products, CI), to the shared docs (`docs/conventions/`, `docs/getting-started.md`…) or to
  `agent-scope.json` is left as an open PR for Nathan's review: never merge a PR whose scope check
  fails.
- Myko is not deployed: never add the `dokploy` tag or Dokploy ids, a dedicated ticket does it.
- PR titles are Conventional Commits, scoped by project: `feat(myko-api): …`,
  `feat(myko-app): …`, `feat(vue-business-myko-api): …`, `docs(myko): …`. A PR body says `Closes #<issue>`,
  so that merging it closes its issue.
- Library code ships with its first consumer: the screen or endpoint that uses it, in the same PR.
  No code for a screen or an endpoint that does not exist yet.
- This file and `docs/myko/spec.fr.md` are Nathan's. A feature PR may add or correct a factual line
  here (a command, a path) when its issue asks for it; any other change to them goes in a PR of
  its own, left open for his review (the scope check fails a change to a line of the spec).
  Never describe the code here: it says it itself.
- Every PR gets a cold review by two larger models before it is merged (see "Keep it simple" for
  what they look for).

## Keep it simple

Nathan wants code he can read in one pass. Simple beats clever, and the issue decides what is
needed, not what might be needed one day.

- Write the straightforward version: a function before a class, a component before a component
  factory, a plain object before a registry. Two or three similar lines are fine; extract a
  helper the third time the same thing appears.
- No abstraction for a future that no issue asks for: no generic base classes, plugin systems,
  strategy patterns, options nobody sets, or layers that only forward a call.
- Follow the repository's patterns as they are (the front lib rules of
  [`docs/conventions/api-front-libs.md`](../../docs/conventions/api-front-libs.md), Flora's API
  layout); never add a layer on top of them.
- Small files, explicit names, few dependencies. A new dependency is justified in the PR's
  `## Why`.
- Tests prove behaviour, not implementation details, and stay simpler than the code they test.
- Delete what is no longer used in the same PR.

## Never blocked

Waiting on Nathan never stops the work. Whatever he has to provide (Zitadel apps and client ids,
Dokploy composes and domains, secrets, a product decision), build everything around it, so that
his answer only fills in a value:

- **Configuration, not constants**: every external value (Zitadel issuer, client id and project
  resource id, API URL, domains) comes from environment variables, as in Espace (`.env` with
  `${…}` placeholders, read at runtime). List each one, with what it is for, in
  `projects/myko/README.md`. A missing value never breaks the build or the tests.
- **Authentication without a Zitadel**: the API's functional and security tests log in with
  `actingAs()` (`Lychen\Test`), they never need a Zitadel. For the app's local runs, screenshots
  and e2e, a fake login is allowed when an explicit variable turns it on
  (`VITE_MYKO_FAKE_AUTH=true`) and the code that reads it sits behind `import.meta.env.DEV` (or the
  test mode), so that a production build can never contain it. Never weaken the API's security to
  get around a missing Zitadel.
- **Deployment**: prepare everything (compose files as Tera's, the list of environment variables,
  the Zitadel app's redirect URIs, a checklist) without the `dokploy` tag or Dokploy ids. Only
  plugging those in waits for Nathan.
- **Product questions**: pick the most reasonable option, keep it easy to change, and ship it.
  The PR says so in a `## Questions for Nathan` section (the choice made, the alternatives).
  Only a choice that is hard to undo, or touches security or secrets, waits for his answer.
- **Shared code**: prefer a Myko-local solution, in Myko's libraries, to a change in shared code.
  If a shared change is truly needed, open it as its own PR for Nathan's review and keep Myko
  moving on the local solution meanwhile.
- **Nothing ready?** Never write code ahead of the screen or endpoint that will use it. What is
  worth doing: simplify existing Myko code, fix what a review found, test code that is used, fill
  an i18n gap, docs. When nothing like that is left, end the run: an idle night saves Nathan's
  quota.

## Working from a cloud session

Since 27/11/2026, Nathan allows every domain for Claude's cloud sessions, so a new session should
reach ghcr.io, Docker Hub, Packagist, repo.yarnpkg.com, nodejs.org and moonrepo.dev. Check it first:
`curl -s -o /dev/null -w '%{http_code}' https://ghcr.io/v2/` answers `401` when ghcr.io is
reachable, `000` when it is blocked.

**Full network**: work as on a laptop. Install proto
(`curl -fsSL https://moonrepo.dev/install/proto.sh | bash -s -- --yes`, then put `~/.proto/bin` and
`~/.proto/shims` on `PATH`), run `proto install`, then `yarn install`, and use the moon tasks:
`moon run myko-api:lint`, `moon run myko-api:format`, `moon run myko-api:test`,
`moon run myko-app:lint`, `moon run myko-app:test`… The session has a Docker daemon: the APIs' dev
containers and the PHP tools' images run there. Push only what passes locally. GitHub's GraphQL API stays closed (last point
below).

**Restricted network** (the check answers `000`): only GitHub and the npm registry. In practice:

- Yarn: `export COREPACK_NPM_REGISTRY=https://registry.npmjs.org`, then `corepack enable` and
  `yarn install` (about 30 s). Node is 22 there, not the version `.prototools` pins: fine for
  installs, lint and tests.
- Moon: `npx -p @moonrepo/cli@<version> moon …` (`<version>` is the `moon` line of
  `.prototools`) installs, but its toolchain plugins come from ghcr.io, so tasks usually fail.
  Run the tools directly instead (ESLint, Prettier, vue-tsc, Vitest, as the task commands in
  `.moon/tasks/*.yml` call them), from the project's folder.
- PHP: no Packagist and no Docker images, so nothing PHP runs locally. Write the code with care, then
  let CI judge: the QG workflow takes 3 to 7 minutes. Read a failed job's log through the REST API
  (`gh api repos/lychen-lab/lychen/actions/runs/<run>/jobs`, then
  `gh api repos/lychen-lab/lychen/actions/jobs/<job>/logs`).
- GitHub's GraphQL API is closed to these sessions: `gh issue …` and `gh pr create` fail. Use
  `gh api repos/lychen-lab/lychen/...` (REST) for issues, comments, labels, PRs and merges.
