# CLAUDE.md · funga

This file complements the monorepo root `CLAUDE.md`. It applies to all work on Funga:
`projects/funga/api` (Funga has no frontend) and the Funga libraries listed below.

Funga is Lychen's fungus reference: the central database of the species a mycelium can belong to,
for the other APIs and the frontends to read, as Flora is for the plants. No one reads it yet:
myko-api still holds a `FungusSpecies` list of its own, the same twelve species under the same codes.

## Required reading

- [`libs/php/api/README.md`](../../libs/php/api/README.md): lychen/api, the conventions funga-api
  follows and the other APIs share (the uuid contract, the DTO resources).

## Projects and libraries

| What                         | Path                                                      | Moon id                                                |
| ---------------------------- | --------------------------------------------------------- | ------------------------------------------------------ |
| API (Symfony + API Platform) | `projects/funga/api`                                      | `funga-api`                                            |
| API SDKs (generated)         | `libs/typescript/funga-api-sdk`, `libs/php/funga-api-sdk` | `typescript-funga-api-sdk`, `lychen-php-funga-api-sdk` |

- `FungusSpecies` (`/api/fungus_species`) is its one resource, read-only: `code` (unique slug, e.g.
  `shiitake`, which a client translates) and `scientificName` (`Lentinula edodes`, its fallback).
  The entity is in `src/Entity/`, its API representation in `src/Api/Resource/FungusSpecies/`.
- Adding a species means adding it to `DefaultFungusSpeciesStory` (development and tests) and to a
  new migration, which is what production runs.
- Every endpoint but `/api/docs` needs a signed-in user (`config/packages/security.php`). Funga's
  Zitadel application does not exist yet: until it is created ([step 3 of Adding an
  API](../../docs/adding-an-api.md#3-sign-in)), only the tests can sign in, with `actingAs()`.
- Wired to the event bus ([lychen/event-bus](../../libs/php/event-bus/README.md)), as every API but
  Espace's: it publishes no event and subscribes to none yet.
- Not deployed yet: [step 8 of Adding an API](../../docs/adding-an-api.md#8-deploy-it) says what it
  takes.
- Its local ports are in the registry,
  [`docs/getting-started.md`](../../docs/getting-started.md#local-ports).
