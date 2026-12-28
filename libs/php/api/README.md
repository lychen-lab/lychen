# lychen/api

API Platform building blocks shared by the Lychen APIs, for resources kept apart from the
Doctrine model with Symfony's object mapper (`#[Map]`), whose relations are exposed and
written by uuid rather than by IRI.

## The uuid contract

An entity linked by uuid needs an int id for the database, a mapped `uuid` field for the
API, and lychen/model's `Lychen\UtilModel\Interface\UuidIdentifiedInterface`
(`getUuid(): Uuid`), which `UuidContract` checks. lychen/api builds on lychen/model, the
resources on the entities: the entities built on its `AbstractIdOrmAndUuidApiIdentified`
fulfill the contract as they are.

## What it holds

| Class                                | Role                                                                                                                                                                                                                                |
| ------------------------------------ | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `Transform\RelationToUuid`           | Entity -> resource: exposes a relation as a uuid (an entity) or a list of uuids (a collection).                                                                                                                                     |
| `Transform\UuidToEntity`             | Input DTO -> entity: resolves the uuid(s) sent by the client into the entities to link.                                                                                                                                             |
| `Validator\UuidExists`               | Reports every unknown uuid as a 422 on its property (`seedLibrary`, `characteristics[1]`), before any mapping.                                                                                                                      |
| `Doctrine\MappedAssociationResolver` | Finds the entity a DTO property refers to, from the `#[Map]` and Doctrine mappings.                                                                                                                                                 |
| `Doctrine\UuidEntityFinder`          | Loads entities by uuid, one query per call.                                                                                                                                                                                         |
| `Doctrine\AfterCommit`               | Runs a call once the outermost transaction is committed, never if it is rolled back: what another process, which reads the database, must be told of a change.                                                                      |
| `State\WorkflowTransitionProcessor`  | Applies a workflow transition to the entity behind a resource, in one transaction on the entity locked with `SELECT ... FOR UPDATE`, persists it, answers with the mapped resource (409 when the state does not allow it).          |
| `State\WorkflowDefinitionProvider`   | Exposes the places and transitions of the workflow of the entity behind a resource, the same for every item, as an `Output\WorkflowDefinition`.                                                                                     |
| `State\WorkflowDiagramProvider`      | Serves a resource's `/workflow_mermaid` operation: the Mermaid diagram of its entity's workflow, current places outlined (`Output\WorkflowDiagram`), the entity loaded like the resource's Get.                                     |
| `State\CountByProvider`              | Counts the items of a resource's collection by the value of one field (a workflow place), under the list's filters and query extensions (`Output\Counts`): the subtotals of a list, without the list.                               |
| `Trait\*Property`                    | Common properties of a resource class: `uuid` (identifier), `createdAt`, `updatedAt`, `code`, `state`. Named `*Property`, never like lychen/model's entity traits (`CreatedAtTrait`: a Doctrine column and its lifecycle callback). |
| `UuidContract`                       | Checks the uuid contract (`isFulfilledBy()`), reads an entity's uuid (`uuidOf()`).                                                                                                                                                  |
| `LychenApiBundle`                    | Registers the services, with the tags the validator factory and the object mapper need.                                                                                                                                             |

## Usage

```php
// The resource: mapped from the entity, relations exposed by uuid.
#[ApiResource(stateOptions: new Options(entityClass: SeedLotEntity::class))]
#[Post(input: SeedLotPost::class, collectDenormalizationErrors: true)]
#[Map(source: SeedLotEntity::class)]
final class SeedLot
{
    use UuidIdentifierProperty;

    #[Map(source: 'seedLibrary', transform: RelationToUuid::class)]
    public ?Uuid $seedLibrary = null;

    /** @var list<Uuid> */
    #[Map(source: 'characteristics', transform: RelationToUuid::class)]
    public array $characteristics = [];
}

// The input DTO: mapped onto the entity, relations written by uuid.
#[Map(target: SeedLotEntity::class)]
final class SeedLotPost
{
    #[Assert\NotNull]
    #[UuidExists]
    #[Map(transform: UuidToEntity::class)]
    public Uuid $seedLibrary;

    /** @var list<Uuid> */
    #[UuidExists]
    #[Map(transform: UuidToEntity::class)]
    public array $characteristics = [];
}
```

Neither `#[UuidExists]` nor `UuidToEntity` names the entity: both read it from the
Doctrine association the property is mapped onto (the DTO's `#[Map(target: Entity::class)]`,
then the property's name, or its `#[Map(target: 'otherName')]`). On a DTO that is not
mapped onto an entity, name it: `#[UuidExists(entity: SeedLibrary::class)]`.

`RelationToUuid` and `UuidToEntity` are transform services: reference them by class name.
`RelationToUuid` also has static `one()` and `many()`, usable as
`[RelationToUuid::class, 'one']`, but the object mapper only calls such an array when
`is_callable()` accepts it. With a wrong class (a stale `use` after a move) or method name,
it reads the array as a list of transform services and fails with
`"...RelationToUuid" is not a valid callable`.

A list replaces the collection through the entity's adder and remover
(`addCharacteristic()` / `removeCharacteristic()`), so `[]` unlinks them all.

flora-api's `SeedLibrary`, `SeedLot` and `Characteristic` resources are the full example,
with their POST and PATCH DTOs and functional tests.

## Workflow transitions

A transition is a PATCH without body on the resource, handled by
`WorkflowTransitionProcessor`:

```php
#[Patch(
    uriTemplate: '/seed_lots/{uuid}/reserve',
    options: ['transition' => 'reserve'], // and 'workflow' => '...' if the entity has several
    input: false,
    map: false,
    processor: WorkflowTransitionProcessor::class,
)]
```

`map: false` is what makes it work with a mapped resource: the provider then hands the
entity itself to the processor, the subject of the workflow. With the mapping on, the
processor would get the resource, and the object mapper would first map that resource back
onto the entity. The processor applies the transition, persists the entity, and maps it
onto the resource for the response, whose `@id` is the resource's own IRI
(`/api/seed_lots/{uuid}`, not the transition's URI: `Serializer\WorkflowTransitionContextBuilder`
points `item_uri_template` at the resource's item GET, since a `Patch` cannot declare an
`itemUriTemplate`). A transition the current state does not allow is a 409
Conflict, with the workflow's reasons. flora-api's `SeedLot` (reserve, release, give) is
the example.

A transition that needs data names an input DTO in place of `input: false`, marked
`#[Map(target: Entity::class)]` like a Post or Patch DTO. API Platform deserializes and
validates it (422), then the processor maps it onto the entity before asking the workflow,
so that a guard can require what was sent. On a 409 nothing is persisted, the input
included. espace-api's `reject` transitions (`AreaProposalReject`: the rejection reason)
are the example.

The transition runs in one transaction: the processor locks the entity's row and reads it
again (`SELECT ... FOR UPDATE`), maps the input onto it, checks the guards and applies the
transition, then flushes and commits. A concurrent transition on the same entity waits for
the lock, and then sees the outcome of the first: two requests cannot both pass the guard. And whatever the
workflow's listeners persist commits with the new state or not at all, which is how an
event recorded in lychen/event-bus's outbox from a `completed` listener is published if,
and only if, the transition happened (see flora-api's `SeedLotWorkflowSubscriber`).

Doctrine's `postFlush` comes before that commit, since the flush is nested in the processor's
transaction. What must follow the commit, such as a call to another process that reads the
change, goes through `AfterCommit::run()` (see espace-api's `ValidationAreaProposalTrigger`).
The call is not kept anywhere: what must not be lost goes through the outbox.

## Workflow definition

`WorkflowDefinitionProvider` exposes the places and transitions of a resource's workflow, so
that a client does not copy them. They belong to the entity's class, not to an item, whose
own place is already in its resource:

```php
// After the plain #[Get], which IRIs are generated from.
#[Get(
    uriTemplate: '/seed_lots/workflow',
    routePriority: 1, // Before /seed_lots/{uuid}.
    // and options: ['workflow' => '...'] if the entity has several
    output: WorkflowDefinition::class,
    map: false,
    provider: WorkflowDefinitionProvider::class,
)]
```

```json
{
  "places": ["available", "reserved", "given"],
  "transitions": [
    { "name": "reserve", "from": ["available"], "to": ["reserved"] },
    { "name": "release", "from": ["reserved"], "to": ["available"] },
    { "name": "give", "from": ["reserved"], "to": ["given"] }
  ]
}
```

- `routePriority` is what makes the router try this route before `/seed_lots/{uuid}`:
  `priority` only orders the operations of the resource.
- Each transition is given once, with every place it leaves (`from`) and leads to (`to`).
  Symfony splits a state machine's transition into one per pair of places: the provider
  merges those of the same name. The two lists do not say which `from` leads to which `to`,
  nor, for a `workflow` type, whether it leaves its `from` places together.
- All the transitions are there, whatever the guards, who may apply them and whether the API
  exposes them: each transition's operation still decides.
- The entity is the resource's `stateOptions` one. No item is read: a `security` expression
  has no entity to check.

flora-api's `SeedLot` is the example.

## Workflow diagrams

`GET .../{uuid}/workflow_mermaid` answers the workflow the entity behind a resource goes
through, as the Mermaid flowchart of the profiler's Workflow panel, with the places it is
currently in outlined, for a front to render with mermaid.js:

```php
#[Get]
// Keep it after the plain Get, which IRIs are generated from.
#[Get(
    uriTemplate: '/seed_lots/{uuid}/workflow_mermaid',
    output: WorkflowDiagram::class,
    provider: WorkflowDiagramProvider::class,
    map: false,
    // options: ['workflow' => '...'] if the entity has several
)]
```

```json
{
  "name": "seed_lot",
  "mermaid": "graph LR\nplace0([\"available\"])\n..."
}
```

`WorkflowDiagramProvider` loads the entity with API Platform's Doctrine item provider, as the
resource's own Get does, so the API's query extensions apply (what the user may not read
answers 404), then dumps the workflow with Symfony's `MermaidDumper`, the one of
`workflow:dump`, given the entity's marking: a state machine labels its arrows with the
transitions, a workflow draws them as nodes. `map: false`, since the diagram is not a mapped
representation of the entity. espace-api's `AreaProposal` and `AreaRequest` are the example.

## Counts by a field

`CountByProvider` gives the subtotals of a list: how many of the items the list would show
hold each value of one field, a workflow place say, for the tabs of a list page.

```php
// After the plain #[Get], which IRIs are generated from.
#[Get(
    uriTemplate: '/area_proposals/place_counts',
    routePriority: 1, // Before /area_proposals/{uuid}.
    options: ['countBy' => 'place'],
    parameters: [ /* the list's filters, but `place` and the sorts */ ],
    output: Counts::class,
    map: false,
    provider: CountByProvider::class,
)]
```

```json
{ "counts": { "draft": 2, "published": 14 }, "total": 16 }
```

- The query is the list's: the provider builds it from the entity's repository as API
  Platform's Doctrine collection provider does, and runs the same collection extensions,
  the operation's parameters (`ParameterExtension`) and the API's own included. What the
  user may not read is never counted. Pagination and eager loading are left out, the sorts
  dropped, then the rows are grouped by the field: `COUNT(DISTINCT o)`, as a filter on a
  collection (`activities.code`) joins one row per match.
- `parameters` declares the list's filters again: PHP refuses a `new` in a class constant,
  and a `#[QueryParameter]` on the class would reach every operation of the resource. Leave
  out the filter on the counted field: it would keep a single count, where a client wants
  each value's. The sorts are useless.
- `countBy` names a column of strings of the entity itself (a place, a string-backed enum),
  not a relation: a numeric value would turn into an integer key, and keys from 0 into a JSON
  list. The counts come sorted by value. A value no item holds is absent from `counts`: a
  client that knows the values (the workflow's places) gives them 0. A null value is counted
  under `""`.
- An operation with `parameters` and no item is a `Get`, not a `GetCollection`: the answer is
  one object, not a Hydra collection, and the OpenAPI document still lists its parameters.

espace-api's `AreaProposal` is the example.

## Wiring an API

1. `moon.yml`: add `lychen-php-api` to `dependsOn`. `moon sync projects` writes it into
   `composer.json`, in `require` and in the `versions` of the `../packages/*` path repository:
   never add it there by hand. Then run the `composer update lychen/api` the sync prints. It
   needs symfony/object-mapper 8.1.9 or later, which turns on API Platform's mapping.
2. `config/bundles.php`: `Lychen\Api\LychenApiBundle::class => ['all' => true]`.

Without the bundle, the API would have to register the services itself, with the
`validator.constraint_validator` tag on `UuidExistsValidator` and the
`object_mapper.transform_callable` tag on `UuidToEntity`. Symfony instantiates an untagged
validator without any argument ("Too few arguments to function
...UuidExistsValidator::__construct()").
