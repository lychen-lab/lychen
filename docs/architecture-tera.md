# tera-api — API exposure

Complements the root `CLAUDE.md` for the API of tera (`projects/tera/api/`). It follows the
conventions of espace-api ([architecture-espace.md](architecture-espace.md#api-exposure-espace-api))
and flora-api (`libs/php/api/README.md`); this file only says where tera differs, and why.

## Resources are DTOs

- **Entities only carry persistence** (`src/Entity`): no API Platform attribute, no
  serialization group. Each resource lives in `src/Api/Resource/<Name>/`: the resource
  (`stateOptions: new Options(entityClass: …)`, `#[Map(source: Entity::class)]`) and its input
  DTOs (`Dto/<Name>Post`, `Dto/<Name>Patch`, `#[Map(target: Entity::class)]`). One resource per
  entity: Symfony keeps a single reverse mapping per source class.
- **Relations are uuids**, read with lychen/api's `RelationToUuid` and written with
  `UuidToEntity` + `#[UuidExists]`, never IRIs. What a screen shows of a related entity it may
  not read is flattened into the resource: a member's `personGivenName` / `personFamilyName`
  (`Api/Transform/PersonName`), the names of its roles (`landRoleNames`, `LandRoleNames`), a
  proposal's `landName`, `landSurface`, `landAltitude`, `landCity` (`LandSummary`).
- **Workflow transitions** are lychen/api's `WorkflowTransitionProcessor` (`input: false`,
  `map: false`, one PATCH per transition, 409 when the state does not allow it). Deletions are
  `map: false`.
- **The API never exposes the int id.** `GET /api/land_members/me?land={uuid}` gives the current
  user's membership of a land with `permissions`, every permission its roles grant.

## Identifiers: uuid v7

Rows are identified by a uuid (`AbstractIdOrmAndUuidApiIdentified`), new ones by a uuid v7.
They used to be identified by a ULID: `Version20261129120000` renamed each `ulid` column to
`uuid`. Both were stored in a native PostgreSQL UUID column, so every row kept its 128 bits;
the API gives them in RFC 4122 form. A row created before has any version and variant digits,
which Symfony's `Requirement::UUID` refuses: a route whose `{uuid}` needs a requirement (to keep
a literal path such as `/land_members/me` or `/land_requests/public` off it) uses
`App\Constant\UuidRequirement::PATTERN`.

A plant of Flora's catalogue (`LandHarvestEntry::$plantId`, `/api/plants/{uuid}`) is named by
Flora's identifier, in the same RFC 4122 form.

## Security: voters decide on entities

tera's permissions are per land: a member holds those of its roles (`LandMemberPermission`), an
API key those it was given. Its voters (`src/Security/Voter`) decide on entities, not on
resources:

- An item operation hands its voter the entity, whether or not the operation maps it onto
  its resource: `security: "is_granted('…', ".Subject::ENTITY.")"` (`Api/Security/Subject`).
  On a Patch it is the entity as read, before the input is mapped onto it.
- A creation has no entity yet: `securityPostDenormalize: "is_granted('…', object)"` gets the
  input DTO, which names its land by uuid (`LandUuidAwareInterface::landUuid()`), and
  `PermissionHolderRetriever` checks the user's membership of that land.
- Collections keep to what the user may list in SQL (`src/Doctrine/QueryExtension`), and their
  voter checks the permission on the `?land={uuid}` filter where there is one.

So a refused item is a 403, as before, where espace and myko answer 404.

## Validation: the input, then the entity

API Platform validates the input DTO, which carries the constraints on what the client sends
(required fields, choices, lengths). The rules that need the whole entity stay on the entity:
a task due before it starts (`LandTask`, which a PATCH sending only `dueDate` must still
check), roles of another land (`LandRolesBelongToLand`), a second draft or published request of
a person (`UniqueStatePerPerson`) or proposal of a land (`LandProposalOnlyOneStatePerLand`).
`Api/State/ValidatingPersistProcessor` decorates the Doctrine persist processor: every write,
the workflow transitions included, validates the entity before it is flushed (422, and a
transition is rolled back).

## Not exposed, or not secured yet

- `LandDeal` has no endpoint: its resource had no field and no security (anyone could apply its
  transitions to any deal). Its entity, workflow and voter are kept for when the feature is built.
- `Address` and `SeedStockEntry` keep their operations without security, as before the
  migration; `SeedStock` is its person's alone, and a new one belongs to the person creating it
  (`SeedStockLinkPersonListener`).
