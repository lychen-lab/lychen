# lychen/fixtures

The frozen ids of the APIs' fixtures that another API's fixtures refer to. An API keeps another
API's entity by its id alone (tera's `LandHarvestEntry::$plantId` is a flora plant): for its
fixtures to point at data that exists, both APIs must know that id before either loads them.

- One class per resource, in the folder of the API that owns it: `src/<Api>/<Resources>.php`,
  `Lychen\Fixtures\<Api>\<Resources>` (`Lychen\Fixtures\Flora\Plants`).
- One constant per entity, named after the owner's fixture reference (`Plants::PLANT_1` is
  `DefaultPlantsStory::PLANT_1`), its value a UUID v7 in RFC 4122 form, and `ALL` listing them.
  Read it with `Uuid::fromString()`, or `Ulid::fromString()` where the owner identifies by ULID:
  both give the same 128-bit value.
- The owner's fixtures create the entity with it (`'ulid' => Ulid::fromString(Plants::PLANT_1)`),
  the other API's fixtures store it (`'plantId' => Uuid::fromString(Plants::PLANT_1)`).
- Never change a value once it is merged: every database loaded from the fixtures, and the
  other API's data, still holds it. A new entity gets a new constant, a removed one loses its
  constant in the same change as the owner's fixture.

Only ids live here, never the entities' data: that stays in the owner's fixtures. Only what
another API refers to does: an API's own references stay in its fixtures (Foundry stories,
`addReference()`).

## Wiring an API

The library is for fixtures and tests only, so a development dependency:

1. `moon.yml`: add `lychen-php-fixtures` to `dependsOn` with `scope: development`. Moon then
   writes it in `require-dev` of `composer.json` and in the `versions` of the `../packages/*`
   path repository.
2. `composer update lychen/fixtures` in the API, and commit its `composer.lock`.
