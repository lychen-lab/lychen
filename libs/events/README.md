# Event examples

The body of every event the APIs publish on the platform's bus, as it is on the wire: one
library per producing domain, `libs/events/<domain>` (moon project `events-<domain>`), one JSON
file per event type, `<domain>.<aggregate>.<action>.v<n>.json`. The headers, the naming and
versioning rules are lychen/event-bus's: see its README,
[On the wire](../php/event-bus/README.md#on-the-wire).

| Library         | Events                           |
| --------------- | -------------------------------- |
| [flora](flora/) | `flora.seed_lot.given.v1`        |
| [tera](tera/)   | `tera.seed_stock.entry_added.v1` |

The services still share no code: each declares its own class for the events it publishes,
and a consumer its own copy, limited to the fields it reads (the tolerant reader of the
event-bus README). The example is the format they both rely on, owned by the producer, and the
tests of both sides read it:

- the **producer's** test checks that the payload it records has the example's fields, no more
  and no fewer, each of the example's JSON type (`Lychen\Test\EventExample::assertMatches()`);
- a **consumer's** test hands its worker the example (`EventExample::body()`), replacing only
  fields the example has, each with a value of the example's JSON type or null, so that it fails
  once the producer removes, renames or retypes a field the consumer reads;
- both APIs list the library in their `dependsOn` (`scope: development`): a change to an
  example marks the consumers affected, and the QG reruns their tests, as a change to a PHP SDK
  does for the APIs that call it. It also redeploys them, as a change to lychen/test does, though
  their production image holds no example.

An example gives every field a value, never null, so that it carries each field's type, and the
producer's test checks a payload with every field set (null is a type of its own there): the
library's README says which fields may be null. Adding a field to an example is compatible;
removing, renaming or retyping one is a new version of the event, in a file of its own,
published alongside the old one.

## How the tests read them

The API containers see this directory at `/events` (`EventExample::DIRECTORY`): the test image
copies it from the `events` build context (`.moon/scripts/docker-buildx.sh`, `BUILD_CONTEXT_EVENTS`
in `.moon/tasks/tag-symfony.yml`), and every API's dev container mounts it (`compose.override.yml`),
so that a test reads the same examples under `moon run <api>:test` as in the QG. An API with a
Dockerfile of its own gets the same build context and copies it the same way
(`COPY --from=events`).

## Adding an event

1. Its example, `libs/events/<domain>/<type>.json`, and a line in the library's README. For a
   domain's first event, create the library: a `moon.yml` as flora's, id `events-<domain>`.
2. The producer's test asserts the payload it records against it, and the producer lists
   `events-<domain>` in its `dependsOn`, `scope: development`.
3. Each consumer subscribes to it (`projects/common/rabbitmq/subscriptions.conf`, which names the
   example), feeds the example to its worker in its test, and lists `events-<domain>` in its
   `dependsOn`, `scope: development`.

The `event-examples` workspace check (`tools/workspace-checks`, run by the QG's Lint job) fails on
an event type that a class declares (`#[AsMessage(serializedTypeName: …)]`) or a service
subscribes to without an example here, and on an example that no class of its producer declares,
listing the consumers that still read it: the producer keeps publishing a version until none does.
The service's own background work is no event between APIs and has none: a background message
keeps its class name as its type, or takes a serialized type name under `<domain>.internal.`, the
prefix the event-bus README reserves for it. The check takes any other serialized type name of an
API for an event's.

A new API copied from another ([Adding an API](../../docs/adding-an-api.md)) keeps the `/events`
mount of its `compose.override.yml`, and its test image gets the directory from the shared
Dockerfile.
