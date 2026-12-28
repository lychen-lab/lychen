---
paths:
  - 'projects/*/api/**'
  - 'libs/php/**'
  - 'libs/events/**'
  - 'projects/common/{rabbitmq,mercure}/**'
---

# Backend (Symfony 8.2 + API Platform 5.0 + PHP 8.5)

- API Platform auto-generates REST APIs from Doctrine entities
- Each API's OpenAPI spec generates its TypeScript SDK (`libs/typescript/<api>-api-sdk`, see [API
  SDKs](api-sdks.md)) and its PHP SDK (`libs/php/<api>-api-sdk`), through which another API calls
  it (see [PHP API SDKs](php-api-sdks.md))
- State management via Symfony Workflow; messaging via RabbitMQ — one **central**
  broker (`projects/common/rabbitmq`) shared by every API: a single durable topic
  exchange (`lychen.events`), one queue per service, routing keys shaped
  `<domain>.<aggregate>.<action>.v<n>`
- Events between APIs go through `libs/php/event-bus` (lychen/event-bus): recorded in an
  outbox in the transaction of the change, published by `lychen:event-bus:relay` under their
  type as routing key, handled once per service behind an inbox (`worker` and
  `outbox-relay` compose services). A service's queue receives its own `<domain>.internal.#`
  work and the event types listed for it in `projects/common/rabbitmq/subscriptions.conf`.
  Each event's format is its producer's example body, `libs/events/<domain>/<type>.json`:
  the producer's tests hold its payload to it, the consumers' tests feed it to their worker,
  and both APIs list `events-<domain>` in their `dependsOn` (`libs/events/README.md`). The
  `event-examples` workspace check fails on an event, declared or subscribed to, without its
  example, and on an example of no event; it takes every serialized type name of an API for an
  event's, but a background message's under `<domain>.internal.`
- Fixtures that refer to another API's data (tera's harvests of flora's plants) use the frozen
  ids of `libs/php/fixtures` (lychen/fixtures, a development dependency): the owner's fixtures
  create the entity with its id, the other API's store it. See its README before adding one.
- Real-time updates via Mercure (SSE) — one **central** hub
  (`projects/common/mercure`) shared by every API, each on its own path prefix
  with its own JWT keys
- **Dates** are stored in UTC: a date-time column is typed `Types::DATETIME_UTC_IMMUTABLE`
  (`DATETIME_UTC_MUTABLE` for a `\DateTime`), always written, as is the type a DBAL query binds
  a date with. The type converts the value to UTC before writing it and reads it back in UTC,
  whatever its offset or PHP's time zone, in a column without time zone (`TIMESTAMP(0)`).
  `datetime`, the type Doctrine infers from a `\DateTimeImmutable` property, keeps the wall clock
  and drops the offset; `datetimetz` depends on the session's time zone. A day without a time
  stays `Types::DATE_IMMUTABLE`. The `utc-dates` workspace check fails on any other date-time type.
  Gedmo's own `TimestampableListener` refuses these types: an API registers lychen/model's
- FrankenPHP as PHP runtime in Docker; PostgreSQL 18 for storage (a local volume from an older
  major: `moon run <api>:db-upgrade`, see `docs/deployment.md`)
- No Redis: Symfony's default cache, local to each container (`cache.system` on APCu and PHP
  files, `cache.app` on the filesystem), as no API shares a cache, a lock or a rate limit between
  its instances. One that must be shared goes in the API's PostgreSQL first (Symfony's Doctrine
  DBAL adapters: `cache.adapter.doctrine_dbal`, the lock's PostgreSQL store), Valkey only if that
  is not enough
- Each API project has its own `compose.yml` (Postgres) for local
  development; RabbitMQ, Mercure and mailpit are shared via the `lychen-network`
- A new API has no generator: copy `projects/myko/api` and rename it (its moon id, the compose
  `name:` and every other `myko` value), with its own `project.description` (then
  `moon run workspace-checks:project-catalogue`) and host ports in `compose.override.yml` that no
  other API uses ([the registry](../getting-started.md#local-ports)). Keep its `symfony.lock`:
  without it, Composer's Flex re-applies every recipe over the `.php` config. Its broker user
  comes from `RABBITMQ_SERVICES` (`projects/common/rabbitmq`), its deploy from a
  `<PROJECT>_DOKPLOY_ID` secret (`docs/deployment.md`). Every step, in order: [Adding an
  API](../adding-an-api.md)
