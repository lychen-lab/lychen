# CLAUDE.md · tera

This file complements the monorepo root `CLAUDE.md`. It applies to all work on Tera, Lychen's
main agricultural platform (lands, their members and tasks, seed stocks, harvests):
`projects/tera/` (`api`, `app`, `website`, `tests-e2e`) and the Tera libraries listed below.

## Required reading

- [`docs/tera/architecture.md`](../../docs/tera/architecture.md), before changing tera-api: DTO
  resources, uuid v7 identifiers, voters on entities, validation, Blameable and Loggable, and
  what is not exposed or secured yet. It only says where tera differs from espace-api
  ([`docs/espace/architecture.md`](../../docs/espace/architecture.md#api-exposure-espace-api))
  and flora-api.
- The events tera consumes and publishes: [`libs/events/flora`](../../libs/events/flora/README.md)
  (`flora.seed_lot.given.v1`) and [`libs/events/tera`](../../libs/events/tera/README.md)
  (`tera.seed_stock.entry_added.v1`), on [lychen/event-bus](../../libs/php/event-bus/README.md).

## Projects and libraries

| What                                                    | Path                                                    | Moon id                                              |
| ------------------------------------------------------- | ------------------------------------------------------- | ---------------------------------------------------- |
| API (Symfony + API Platform)                            | `projects/tera/api`                                     | `tera-api`                                           |
| App (Vue 3 PWA), parked: not deployed                   | `projects/tera/app`                                     | `tera-app`                                           |
| Website (Vite-SSG), parked: not deployed                | `projects/tera/website`                                 | `tera-website`                                       |
| End-to-end tests (Playwright, real Zitadel, local only) | `projects/tera/tests-e2e`                               | `tera-tests-e2e`                                     |
| API SDKs (generated)                                    | `libs/typescript/tera-api-sdk`, `libs/php/tera-api-sdk` | `typescript-tera-api-sdk`, `lychen-php-tera-api-sdk` |
| API front lib (endpoint composables)                    | `libs/vue/tera-api`                                     | `vue-tera-api`                                       |
| Domain components and the labels of tera's codes        | `libs/vue/tera`                                         | `vue-tera`                                           |
| Constants                                               | `libs/typescript/tera`                                  | `typescript-tera`                                    |
| Brand assets                                            | `libs/assets/tera`                                      | `assets-tera`                                        |

- tera-api calls flora-api through flora's PHP SDK, wrapped in `Service/Flora/FloraPlantClient`.
  Its fixtures refer to flora's plants by the frozen ids of `libs/php/fixtures`.
- tera's components and pages know no API: they use the endpoint composables of
  `libs/vue/tera-api` and the concepts of `libs/typescript/front-model-business`.
- Its local ports are in the registry,
  [`docs/getting-started.md`](../../docs/getting-started.md#local-ports).
- Its E2E suite needs a running stack: `moon run tera-api:dev`, then `moon run tera-app:dev`.
