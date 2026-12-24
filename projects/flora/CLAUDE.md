# CLAUDE.md · flora

This file complements the monorepo root `CLAUDE.md`. It applies to all work on Flora:
`projects/flora/api` (Flora has no frontend) and the Flora libraries listed below.

Flora is Lychen's plant reference: the plant catalogue (plants, species, families and their
characteristics) and the seed libraries with their seed lots. Other APIs read it: tera-api calls
it through its PHP SDK and consumes its events.

## Required reading

- [`libs/php/api/README.md`](../../libs/php/api/README.md): lychen/api, the conventions flora-api
  follows and the other APIs share (the uuid contract, relations as uuids, workflow transitions
  and diagrams).
- [`libs/events/flora/README.md`](../../libs/events/flora/README.md): the events flora publishes
  (`flora.seed_lot.given.v1`, consumed by tera), on
  [lychen/event-bus](../../libs/php/event-bus/README.md).
- [`projects/flora/api/load/README.md`](api/load/README.md): the load test (`moon run flora-api:load-test`).

## Projects and libraries

| What                                                          | Path                                                      | Moon id                                                |
| ------------------------------------------------------------- | --------------------------------------------------------- | ------------------------------------------------------ |
| API (Symfony + API Platform)                                  | `projects/flora/api`                                      | `flora-api`                                            |
| API SDKs (generated)                                          | `libs/typescript/flora-api-sdk`, `libs/php/flora-api-sdk` | `typescript-flora-api-sdk`, `lychen-php-flora-api-sdk` |
| API front lib (endpoint composables; no frontend uses it yet) | `libs/vue/business/flora/api`                             | `vue-business-flora-api`                               |
| Example bodies of its events                                  | `libs/events/flora`                                       | `events-flora`                                         |

- `SeedLibrary`, `SeedLot` and `Characteristic` are DTO resources (`src/Api/Resource/<Name>/`),
  identified by uuids: the shape myko-api copies. The catalogue's entities (`Plant`, `Species`,
  `Family`…) are still API Platform resources themselves, identified by their uuid too.
- flora-api's `phpstan.dist.neon` also analyses the shared PHP libraries but lychen/config
  (espace-api's) and lychen/model (tera-api's), under flora's level and baseline.
- Its local ports are in the registry,
  [`docs/getting-started.md`](../../docs/getting-started.md#local-ports).
