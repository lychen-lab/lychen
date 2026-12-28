# espace — Architecture

Complements the root `CLAUDE.md` for everything specific to espace (`projects/espace/`): its
API, its app and its website. [`projects/espace/CLAUDE.md`](../../projects/espace/CLAUDE.md)
points here.

It has two parts. [As built](#as-built) describes the code as it is: read it before changing
espace. [Target architecture (not implemented)](#target-architecture-not-implemented) is the
intended design of the validation and matching process, on Temporal and Novu. Parts of it are
built: its Minio part, the proposals' photos (see [Photos](#api-exposure-espace-api)), the
foundation its workflows run on, the proposals' validation and a contact's lifecycle (see
[Temporal and Novu: the foundation](#temporal-and-novu-the-foundation) and what follows it).

## As built

### Projects and shared services

- **`espace-api`** (`projects/espace/api`): Symfony + API Platform, with its own PostgreSQL
  (`compose.yml`) and its Temporal worker (`temporal-worker`, see
  [Temporal and Novu: the foundation](#temporal-and-novu-the-foundation)).
- **`espace-app`** (`projects/espace/app`): Vue 3 PWA, for signed-in users only. It lists the
  land proposals and requests, shows one, and keeps favourites in the browser's `localStorage`
  (not tied to the account). Under "My spaces" (`/my-land-proposals`), an owner creates a land
  proposal, edits it as a draft, submits it to moderation, follows its state, archives or deletes
  it. Moderators review the submitted listings under `/moderation`. Requests have no screens of
  their owner's yet.
- **`espace-website`** (`projects/espace/website`): static site (SSG), a home page and the terms
  of use.

All three are deployed through Dokploy by the monorepo's pipeline
([deployment.md](../deployment.md)). The API relies on the shared services:

- **Zitadel** (`projects/zitadel`; the shared dev instance when run locally): the app signs in
  with it, the API checks its tokens (lychen/zitadel). Moderators hold its
  `ROLE_ESPACE_MODERATOR` role, see [Listing lifecycle and moderation](#listing-lifecycle-and-moderation).
- **The central Mercure hub** (`projects/common/mercure`), on the `espace` tenant, see
  [Real-time updates](#real-time-updates).
- **The central RabbitMQ broker** (`projects/common/rabbitmq`): the broker provisions the
  `espace.events` queue and lychen/config points Messenger at it, but the API dispatches no
  message, and neither publishes nor subscribes to an event of the bus.

Locally, `moon run espace-api:dev` starts the API with mailpit, Mercure and RabbitMQ, Temporal's
development server and the worker, and
`moon run espace-app:dev` the app.

### API exposure (espace-api)

API resources are DTOs, not Doctrine entities: entities (`src/Entity`) only carry persistence, and each resource lives in `src/Api/Resource/<Name>/`.

- **One read resource per entity**, declared with `stateOptions: new Options(entityClass: …)` and `#[Map(source: Entity::class)]`. Keep it the only class mapped _from_ that entity: Symfony registers a single reverse mapping per source class, so property-level `#[Map]` attributes on a second DTO are silently ignored.
- **Writes go through input DTOs** (`Dto/<Name>Post`, `Dto/<Name>Patch`) marked `#[Map(target: Entity::class)]`. API Platform maps them onto the entity, persists it and maps the result back to the resource. The only custom processors are the ones of the [listing lifecycle](#listing-lifecycle-and-moderation). Patch DTO properties stay uninitialized so that only the fields sent by the client are applied (merge-patch).
- **Validation lives on the input DTOs**: API Platform validates the deserialized DTO, not the entity, so constraints declared on entities are not enforced by the API.
- **Relations and computed fields use transforms**: `#[Map(source: 'relation', transform: …)]`. Dotted source paths (`relation.field`) resolve to `null` under the reverse mapping. Transforms that need services (e.g. activity codes → `AreaActivity`) implement `TransformCallableInterface`.
- **The listings' visibility is enforced in SQL** by `AreaVisibilityExtension`, for `AreaProposal` and `AreaRequest`: reads return the public items (published proposals, active requests) plus the user's own, writes only reach the user's own; anything else answers 404. Moderators get more, see [Listing lifecycle and moderation](#listing-lifecycle-and-moderation).
- **Filters** are declared with `QueryParameter` and API Platform's filters (`ExactFilter`, `PartialSearchFilter`, `SortFilter`); nested properties such as `activities.code` resolve against the entity. `?mine=true` (`MineFilter`, the parameter's `property` naming the owner association) keeps the current user's own, `?mine=false` leaves them out.
- **Counts by place**: `GET /api/area_proposals/place_counts` and `GET /api/area_requests/place_counts` give the number of listings the user may see in each workflow place, for the tabs of a list (lychen/api's `CountByProvider`, see [its README](../../libs/php/api/README.md#counts-by-a-field); in the front, `useGetAreaProposalStateCounts` and `useGetAreaRequestStateCounts`). Each declares its collection's filters again, but `place` and the sort: a filter added to a `GetCollection` goes there too.
- **Details and location** (B1): a proposal says what kind of space it is (`areaType`), what it offers (water, tools, storage, reduced-mobility access, sun, soil), its rules, what its owner expects in return (`compensation`) and when it is available; a request, the kinds of space it would take (`areaTypes`), how far it would go (`searchRadius`) and when. Every one is optional, so that a form without them still works. Both have a `postalCode`, from which `GeolocateProcessor` geocodes the municipality on `POST` and on a `PATCH` that moves it (`ApiAdresseGeocoder`, the national address API served by IGN's Géoplateforme, `GEOCODER_URL`; a stub in the tests, and nothing in the fixtures, which set their coordinates). A city the service does not know (a district, an associated commune, a name of two letters) falls back to its postal code alone, and a listing still without coordinates is geocoded once more when it is submitted (`GeolocateBeforeSubmitProcessor`), the last time its content may change. The precise coordinates stay in the database: the API gives them rounded to two decimals, about a kilometre (`PublicLocation`), and measures every distance from there, so that no search pinpoints a listing.
- **Search by distance**: `?near=lat,lng&radius=km` (`NearFilter`, 10 km by default, 1 to 200) keeps the listings within the radius and gives each its `distance` in km. The haversine formula runs in plain PostgreSQL through a DQL function (`PUBLIC_DISTANCE_KM`), with no PostGIS or earthdistance to install in the shared Postgres image: the lists are small. Proposals also filter by `areaType` and `surfaceToShare[gte|gt|lte|lt|between]` (`ComparisonFilter`; `SurfaceComparison` refuses anything but whole numbers, a 422).
- **Photos** (B2): a proposal's photos lie in an S3 bucket (MinIO, `espace-lychen-area-proposals`), which the browser reaches straight through URLs the API signs; the API never serves a file. Its owner adds one to a draft with `POST /api/area_proposals/{uuid}/photos` (`{contentType, size}`: a jpeg, png or webp of 5 MB at most, 10 photos at most), which answers with the pending `AreaProposalPhoto` and its `uploadUrl` (a presigned PUT, 15 minutes); the browser PUTs the file there, then `PATCH /api/area_proposal_photos/{uuid}/confirm` checks the object (its type, its size: a presigned URL signs neither) and makes the photo `ready`, or removes a file other than the one announced, or that is no such image (422). What it shows is a copy without the metadata (`PhotoMetadata`), which hold the position a phone took it at: only the orientation and the colour profile are kept. The copy lies under a key of its own (`photos/…`), as the upload URL still holds after the confirmation: what it may bring under `area-proposals/…` is shown nowhere, and a lifecycle rule of the bucket on that prefix may expire it. `PATCH /api/area_proposal_photos/{uuid}` (`{position}`) reorders the ready ones, `DELETE` removes one. A photo is its owner's only (`AreaProposalPhotoOwnerExtension`: 404 for anyone else) and changes while its proposal is a draft only (409). The proposal gives its ready `photos` in their order, each `{uuid, url}` with a GET URL that shows it for an hour at least (`ReadyPhotos`), under its own visibility: one URL per photo for every request of a 10-minute window (`PhotoDownloadUrls`), so that a representation, and its ETag, stays the same while its photos do. Removing a photo or its proposal removes its objects (`AreaProposalPhotoStorageListener`); `app:area-proposal-photos:purge-pending` removes the photos whose upload never came within an hour (schedule it hourly), and `app:photo-storage:setup` creates the bucket. `PhotoStorage` is the seam: `S3PhotoStorage` (AsyncAws S3, `S3_*` variables) signs with the address the browser sees (`S3_PUBLIC_ENDPOINT`) and heads, reads, writes and deletes with the API's (`S3_ENDPOINT`); the tests use `InMemoryPhotoStorage`. Locally, `compose.override.yml` runs MinIO (ports 19900 and 19901). Front: `useUploadAreaProposalPhoto` (`libs/vue/business/espace/api/composables`) runs the three steps, and removes the pending photo when the upload or its check fails.
- **Public reads** (B3): `GET /api/public/area_proposals` and `/{uuid}` (`PublicAreaProposal`) answer anyone, signed in or not (`access_control`: `PUBLIC_ACCESS` on `^/api/public/`, GET and HEAD only), with the published proposals only, whoever asks, their owner included (the operations' `publicRead` option in `AreaVisibilityExtension`). Mapped by hand in `PublicAreaProposalProvider` (the object mapper knows one class mapped from the entity), they give nothing of the proposer, no rejection reason and no altitude, the point rounded to two decimals, the first photo only; filters `city`, `activity`, `areaType`, `surfaceToShare`, `near`/`radius` and `order[createdAt]`, at most 30 a page, which `?pagination=false` does not turn off. `App\Security\PublicRead` limits each client address to 300 requests a minute (`rate_limiter.php`, 429 with `Retry-After`) and answers 304 to a request that has the ETag; the responses are public for 60 seconds. CORS opens the prefix to the public site (`CORS_PUBLIC_ALLOW_ORIGIN`, by default `espace.lychen.org` and the website's local port 5145; never empty, which would let any origin in). Front: `useGetPublicAreaProposals` and `useGetPublicAreaProposal` (`libs/vue/business/espace/api`, `endpoints/public-area-proposal/`) send no token (`usePublicEspaceApi`). The privacy policy (F4) must say that the published proposals are public, their city and approximate point included.
- **Workflow diagrams**: a resource whose entity has a Symfony workflow exposes `GET /api/<resources>/{uuid}/workflow_mermaid` (lychen/api's `WorkflowDiagramProvider`, see [its README](../../libs/php/api/README.md#workflow-diagrams)), the Mermaid flowchart of the profiler's Workflow panel with the item's current place outlined, for any front to render with mermaid.js. The entity is loaded like the resource's own Get, so the visibility rules above apply. Declare the operation after the plain `#[Get]` (IRIs are generated from the first one) with `map: false`.

### Listing lifecycle and moderation

An `AreaProposal` and an `AreaRequest` are both _listings_ (`AreaListingInterface`): created
as a draft, submitted by their owner, then published or sent back by moderation. Each has its
own Symfony workflow, with the same shape:

| Transition            | `AreaProposal` (`area_proposal_publishing`) | `AreaRequest` (`area_request_validation`)   | Who       |
| --------------------- | ------------------------------------------- | ------------------------------------------- | --------- |
| `submit`              | `draft` → `verification`                    | `draft` → `pending_validation`              | owner     |
| `publish` / `approve` | `verification` → `published`                | `pending_validation` → `active`             | moderator |
| `reject`              | `verification` → `draft`                    | `pending_validation` → `draft`              | moderator |
| `archive`             | `verification`, `published` → `archived`    | `pending_validation`, `active` → `archived` | owner     |

- **One operation per transition**: `PATCH /api/area_proposals/{uuid}/<transition>` (and
  `/api/area_requests/…`), handled by lychen/api's `WorkflowTransitionProcessor`. It answers
  200 with the listing, or **409** when its current place does not allow the transition.
  `reject` is the only one with a body, `{"rejectionReason": "…"}` (required, 422 otherwise);
  the others take none.
- **A rejected listing is a draft again**, with its `rejectionReason`: the owner fixes it and
  submits it again, which clears the reason. A draft is only readable by its owner, so the
  reason is too.
- **Content can only be edited as a draft**: `PATCH /api/area_proposals/{uuid}` on any other
  place is a 409 (`DraftContentProcessor`).
- **`archive` sets `archivedAt`.**
- **Moderators** hold the Zitadel role whose key is `ROLE_ESPACE_MODERATOR`
  (`App\Security\Role::MODERATOR`; Zitadel role keys are copied as they are onto
  `Person::$roles`). `AreaVisibilityExtension` lets them read the listings waiting for
  moderation (`verification`, `pending_validation`) on top of what everyone reads, and apply
  the moderation transitions to what they can read, except their own listings — nothing else:
  no edit, no deletion, none of the owner's transitions on someone else's listing. Nobody
  decides on their own listing: a moderation transition on it answers 404, to a moderator as
  to anyone else, so that every listing is checked by someone other than its owner. For anyone
  who is not a moderator, a moderation transition answers 404, their own listings included.
- **404, 409, never 403**: what the user may not reach is a 404 (the restriction is in the
  SQL query); what they reach but whose place does not allow the operation is a 409.
- **One's own listings and the moderation queue are plain collection queries**: "my listings" is
  `?mine=true` (optionally with `&place=`), which espace-app's "My spaces" uses for proposals;
  the moderation queue is `?place=verification&mine=false` (`?place=pending_validation&mine=false`
  for requests) as a moderator: without their own, which they may not decide on. espace-app has
  no screen yet for one's own requests.
- **Front:** espace-app's `/moderation` screen (`views/moderation`, `views/moderation-listing`)
  shows both queues and applies the transitions through `usePublishAreaProposal`,
  `useRejectAreaProposal`, `useApproveAreaRequest` and `useRejectAreaRequest`
  (`libs/vue/business/espace/api`). The app reads the role from the user profile's
  `urn:zitadel:iam:org:project:roles` claim (`hasRole()` of the auth that `createZitadelAuth`
  gives, `libs/vue/zitadel`) only to show the entry and guard the routes. A transition on a
  listing another moderator handled first is a 409 (or a 404 once it is a draft again):
  `isAlreadyModerated` reads both.
  Unlike the owner's transitions, which refetch the listing, a moderation transition puts its
  answer in the listing's cache: the answer is the listing as a GET now gives it, and after a
  rejection the moderator could not refetch it (a draft again, a 404).
- **The rules live in the domain, not in the API**: `AreaLifecycleSubscriber` binds them to the
  workflows' events (a rejection needs a reason, submitting clears it, archiving dates the
  listing), so they hold whoever applies a transition. `AreaLifecycle`
  (`submit`, `accept`, `reject`, `archive`, `isEditable`) is the entry point of code that is not
  an API operation, such as the activities of the
  [target architecture](#target-architecture-not-implemented)'s workflows, which call it as it
  is, then persist. A proposal's transitions start and signal its validation
  workflow ([Proposal validation](#proposal-validation-validationareaproposalworkflow)), which
  tells its owner; a request's are still the whole process.

### Contacts

A person looking for a space asks a published proposal's owner for a contact (B4): the
`AreaMatch` entity, its lifecycle the `area_match_lifecycle` state machine
(`AreaMatchWorkflow`), stored in the database. The API's operations
apply the parties' transitions, and Temporal's `MatchLifecycleWorkflow` tells them and expires an
unanswered request ([Contact lifecycle](#contact-lifecycle-matchlifecycleworkflow)).

| Place       | Reached by                          | Who                                  |
| ----------- | ----------------------------------- | ------------------------------------ |
| `requested` | `POST /api/area_matches`            | the requester                        |
| `accepted`  | `PATCH …/{uuid}/accept`             | the proposal's owner                 |
| `declined`  | `PATCH …/{uuid}/decline`            | the proposal's owner                 |
| `cancelled` | `PATCH …/{uuid}/cancel`             | the requester, requested or accepted |
| `agreed`    | `PATCH …/{uuid}/agree`              | the requester, once accepted         |
| `expired`   | `MatchLifecycleWorkflow` (Temporal) | nobody: unanswered past `respondBy`  |

- **The request**: `{proposal, request?, introduction}`, the proposal published and someone
  else's, the request (optional) one of the requester's own still open, the introduction 20 to
  1,000 characters, which the owner reads before answering (422 otherwise). One contact at a
  time per proposal and requester: 409 while one is `requested` or `accepted` (a partial unique
  index holds it against two requests at once). 10 requests a day at most per person (429,
  `CreateAreaMatchProcessor::DAILY_LIMIT`, counted in the database).
- **Its two parties only** read a contact and its messages: `AreaMatchPartyExtension` restricts
  them in SQL, 404 for anyone else, and each transition to its side (the operation's `party`
  option: the requester gets a 404 on `accept`, the owner on `agree`). A transition its place
  does not allow is a 409 (`WorkflowTransitionProcessor`). `GET /api/area_matches` lists the
  user's, `?role=owner` those on their proposals, `?role=requester` those they asked for,
  `?place=`, the latest activity first (`last_activity_at`: the request, an answer, a message or
  the end, never a reading), and `/place_counts` counts them. Each gives the proposal's id, title and city, both
  parties' first names, the latest message (`lastMessage`, 140 characters, and `lastMessageAt`), the user's `myRole` and their `unreadMessages`.
- **A contact keeps its proposal**: `DELETE /api/area_proposals/{uuid}` is a 409 as soon as
  someone asked for a contact about it, whatever its place, since the messages are the other
  party's as well (`DeleteAreaProposalProcessor`). Archiving withdraws it.
- **The conversation** opens once the owner accepts, and stays open after the agreement:
  `POST /api/area_matches/{uuid}/messages` (`{content}`, 2,000 characters, plain text; 409 in any
  other place), `GET /api/area_match_messages?match=<uuid>` (oldest first, `order[createdAt]=desc` the newest, by date then id; 30 a page; `mine`
  says who wrote each), `PATCH /api/area_matches/{uuid}/read` marks the other party's read.
- **The rules live in the domain**: `AreaMatchLifecycleSubscriber` binds them to the workflow's
  events, so that they hold whoever applies a transition. A request past its `respondBy` (14
  days, `AreaMatchLifecycle::RESPONSE_DELAY`) can no longer be answered, an answer dates
  `answeredAt` and an end `endedAt`, and the agreement archives the request it answers.
  `AreaMatchLifecycle` (`request`, `apply`, `expire`) is the entry point of code that is not an
  API operation: the activities of `MatchLifecycleWorkflow`
  ([Contact lifecycle](#contact-lifecycle-matchlifecycleworkflow)) call it as it is, and so
  does `app:area-matches:expire`, a daily backstop.

### Real-time updates

The API pushes data changes to open screens through the monorepo's central Mercure hub,
on the `espace` tenant — see [deployment.md](../deployment.md#central-mercure-hub).

- **Published from Doctrine, not from the API write path.** `AreaProposalMercureListener`
  publishes every committed write to an `AreaProposal`, whoever makes it (the API, fixtures,
  a command): the status changes that the future Temporal activities persist will reach the
  front with no extra code in them.
- **Private updates, IRI paths as topics** (`/api/area_proposals/{uuid}`): the hub only
  delivers what the user's token (`GET /api/mercure_subscription`) allows — the
  `/api/area_proposals/:uuid` URL pattern — and a process with no request host (a command,
  a future worker) publishes to the same topics as the API.
- **Mercure 1.0 protocol end to end:** OAuth 2.0 access tokens (`iss`
  `urn:lychen:espace-api`, `aud` the hub's public URL), `match` / `match_urlpattern`
  selectors, and the token in an `Authorization` header, never in the URL.
- **Front:** `useEspaceLiveUpdates()` in `libs/vue/business/espace/api`, called once by the app's
  layout, keeps what every endpoint composable read in step: a proposal changes in place, and the
  lists on screen are refetched, at once.
- **Only a published proposal is pushed whole**: every signed-in user may subscribe to the
  proposals' topics, while the API hides a proposal in any other place from most of them. Such a
  change, like a deletion, is pushed as the `@id` alone, and a screen that shows the proposal reads
  it with a `GET` (200 for its proposer, with its `rejectionReason`; 404 for the others). Whole, but
  without its `mine` (whether the user proposed it), which depends on who reads it: the app offers
  to contact the owner of someone else's only.
- **Contacts reach their two parties only**: `AreaMatchMercureListener` publishes a contact on
  its IRI and a message on `<contact IRI>/messages`, both also on each party's own topic,
  `/api/people/{userIdentifier}/area_matches` (`AreaMatchTopics`), which the user's token
  grants them alone (an `exact` selector next to the proposals' pattern). An update leaves out
  what depends on who reads it (`myRole`, `unreadMessages`, a message's `mine`): refetch for
  those.
- **Not a notification channel.** Mercure mirrors data to screens that are open. espace's
  notifications leave from Temporal activities, through Novu (see
  [Temporal and Novu: the foundation](#temporal-and-novu-the-foundation)).

### Temporal and Novu: the foundation

What the [target](#target-architecture-not-implemented)'s workflows run on (B5a). Its
workflows: [Proposal validation](#proposal-validation-validationareaproposalworkflow) and
[Contact lifecycle](#contact-lifecycle-matchlifecycleworkflow).

- **The worker**: `bin/worker.php` (`App\Temporal\Worker\TemporalWorker`) under RoadRunner
  (`.rr.yml`), the `temporal-worker` service of `compose.yml`: the API's image and environment,
  on the task queue `espace` (`TEMPORAL_TASK_QUEUE`). A class with Temporal's
  `#[WorkflowInterface]` or `#[ActivityInterface]` is one of its workflows or activities
  (`Kernel::build()`), an activity being a service of the container, whose services are reset
  after each activity (`ResetServicesInterceptor`).
- **The API starts and signals the workflows over Temporal's HTTP API** (`TemporalClient`:
  `HttpTemporalClient`, at `TEMPORAL_HTTP_URL`; a Temporal server 1.22 or later), with ids only.
  Starting a workflow that is already running does nothing more (`USE_EXISTING`); a signal to no
  running workflow throws `WorkflowNotFound`. Not the SDK's gRPC client: its grpc extension
  cannot be in the production image (compiled under QEMU for arm64, it pushed every API image
  build past GitHub's 6 h limit). espace-api therefore has its own `Dockerfile`: the shared one,
  plus `sockets` and RoadRunner in every image, and `grpc` and Temporal's test server in the dev
  and test images only.
- **Notifications**: `Notifier` (`NovuNotifier`, at `NOVU_API_URL` with `NOVU_API_KEY`), called
  from activities only: a trigger of a Novu workflow, to the subscriber that is the person's
  Zitadel id, with a `transactionId` that a retry repeats. Without a key, the notification is
  only logged in dev and test, and fails in production, for Temporal to retry it once the key is
  there. So does a trigger that Novu takes without processing it (a workflow that is off, or has
  no step). Its errors never quote the payload, as Temporal keeps them. Novu's templates are not in the monorepo.
- **Locally**, `moon run espace-api:dev` also starts Temporal's development server (`temporal`,
  its web UI on http://localhost:19233) and the worker: the `temporal` compose profile, which
  espace-api's `up` and `down` set. TODO: the shared DEV instances of Temporal and Novu (their
  addresses, namespace and key). A Dokploy environment runs the worker once its compose sets
  `COMPOSE_PROFILES=temporal` and the Temporal variables.
- **Tests**: the Temporal Test Framework (`tests/Utils/Temporal/WorkflowTestCase`). The first
  workflow test starts, in the container, the time-skipping test server and RoadRunner with the
  worker in the test environment (`.rr.test.yml`). An activity that touches PostgreSQL is mocked
  there (`$this->activityMocks`) and tested on its own as a service: the worker is another
  process, out of the tests' transaction. `InMemoryNotifier` stands for Novu.
  `TemporalHarnessTest` runs the harness on a workflow of its own
  (`tests/Functional/Temporal/Fixture`, registered in the test environment only).

### Proposal validation (`ValidationAreaProposalWorkflow`)

The first workflow of the [target](#target-architecture-not-implemented) (B5b): a submitted
proposal is checked, waits for moderation, and its owner is told of the decision.

| Workflow                         | PHP classes (`App\Temporal\AreaProposal`)                                                             | Queue    | Workflow id                       |
| -------------------------------- | ----------------------------------------------------------------------------------------------------- | -------- | --------------------------------- |
| `ValidationAreaProposalWorkflow` | `ValidationAreaProposalWorkflow`, `ValidationAreaProposalActivities`, `ValidationAreaProposalTrigger` | `espace` | `area-proposal-validation-{uuid}` |

- **Started by the owner's `submit`, signalled by moderation's decision**:
  `ValidationAreaProposalTrigger` notes the transitions of `area_proposal_publishing` (whoever
  applies them) and, once they are committed (`AfterCommit`, lychen/api), starts the workflow with
  the proposal's UUID, or sends it the signal `decided` (no argument) after `publish` or
  `reject`, through signal-with-start: a decision reaches a workflow even when its start was
  lost (`App\Temporal\CommittedTemporalCalls` sends what the triggers noted). Temporal out
  of reach fails no request, as the change is already written: it is logged.
- **Its steps**: the activity `check` (whether the proposal still waits for moderation, and its
  coordinates, geocoded once more if the geocoder failed when the owner wrote it), then the wait
  for `decided`, 30 days at most (`MODERATION_DAYS`: past them the run ends, and a later
  decision starts a new one), then the activity `notifyOwner`. One run per submission: a
  proposal sent back and submitted again starts a new one.
- **The decision itself stays the API's**: the moderator's `PATCH …/publish` or `…/reject`
  applies the transition through `AreaLifecycle` as before, and answers with the listing as it
  now is (or a 409), which the moderation screen relies on. The workflow orchestrates around
  it: it does not apply it. (The ticket had an activity apply it after the signal, which would
  have made the moderator's answer asynchronous.)
- **Notifications** (Novu, to the owner's Zitadel id): `area-proposal-published` (`proposalId`,
  `title`) and `area-proposal-rejected` (the same and `rejectionReason`). Their templates are
  Novu's, to be created there. Each run's notification has one `transactionId` (the run's
  workflow and run ids): an activity run again sends nothing more.
- **Tests**: `ValidationAreaProposalWorkflowTest` (the orchestration, activities mocked, the
  30 days skipped), `ValidationAreaProposalActivitiesTest` (each activity on PostgreSQL, run
  twice), `ValidationAreaProposalTriggerTest` (the API's starts and signals, recorded by
  `RecordingTemporalClient`).

### Contact lifecycle (`MatchLifecycleWorkflow`)

The second workflow of the [target](#target-architecture-not-implemented) (B5c): a contact's
parties are told of it, and its deadline is Temporal's timer.

| Workflow                 | PHP classes (`App\Temporal\AreaMatch`)                                        | Queue    | Workflow id                   |
| ------------------------ | ----------------------------------------------------------------------------- | -------- | ----------------------------- |
| `MatchLifecycleWorkflow` | `MatchLifecycleWorkflow`, `MatchLifecycleActivities`, `MatchLifecycleTrigger` | `espace` | `area-match-lifecycle-{uuid}` |

- **Started by the request, signalled by the answer**: `MatchLifecycleTrigger` starts the
  workflow when an `AreaMatch` is persisted, and sends it the signal `answered` (no argument)
  after `accept` or `decline`, or a `cancel` before any answer, through signal-with-start.
  What follows the answer (the conversation, `agree`, a later `cancel`) is no longer its
  concern. As for the proposals, the calls leave once the change is committed
  (`App\Temporal\CommittedTemporalCalls`), and Temporal out of reach fails no request.
- **Its steps**: the activity `notifyOwner` and, alongside, so that a notification that keeps
  failing does not hold the deadline, the wait for `answered`, 14 days at most
  (`AreaMatchLifecycle::RESPONSE_DAYS`, the delay of `respondBy`), then:
  - unanswered, the activity `expire` applies `expire` through `AreaMatchLifecycle` (it fails,
    for Temporal to retry it, while the contact is not yet past its `respondBy`: the clocks of
    Temporal and the API may differ);
  - answered, the activity `notifyRequesterOfAcceptance`, which tells the requester if the owner
    accepted, and nobody otherwise: a refusal or a withdrawal ends silently.
- **Notifications** (Novu): `area-match-requested`, to the owner (`matchId`, `proposalId`,
  `proposalTitle`, `requesterFirstName`, `introduction`), and `area-match-accepted`, to the
  requester (the same three ids and `ownerFirstName`), each with a `transactionId` of its run.
  The parties see these first names in the contact already. A new message notifies nobody yet.
- **`app:area-matches:expire` stays**, no longer needed hourly: a daily run catches the contacts
  whose workflow never started (requested before it was deployed, or Temporal out of reach
  then and no answer since).
- **Tests**: `MatchLifecycleWorkflowTest` (the 14 days skipped), `MatchLifecycleActivitiesTest`,
  `MatchLifecycleTriggerTest`.

## Target architecture (not implemented)

> **Status: not implemented.** This part is the intended design of espace's validation and
> matching process. Of it, the monorepo has the proposals' photos on Minio, the foundation the
> workflows run on, the proposals' validation and a contact's lifecycle (see As built); not
> `ValidationAreaRequestWorkflow` nor `MatchingWorkflow`. Today the
> validation is the Symfony workflows of
> [Listing lifecycle and moderation](#listing-lifecycle-and-moderation), applied through API
> operations. The conventions below are the ones to follow when this design is built; until
> then, they describe no code.
>
> Two details do not match what has been built, and the code prevails on both. The design
> starts a validation on the `POST` of a listing, which now only creates a draft: the trigger
> becomes the owner's `submit` transition. It also puts espace's database in a PostgreSQL shared
> with the other services, while espace-api has its own.

### Infrastructure

To be deployed via **Dokploy**.

```
Dokploy
├── PostgreSQL
│   ├── DB: zitadel
│   ├── DB: temporal
│   ├── DB: novu
│   └── DB: espace_lychen
├── Temporal Server + UI
├── Novu
├── Zitadel
├── Minio
│   └── Bucket: espace-lychen-area-proposals
└── espace.lychen
    ├── API (Symfony + API Platform)
    ├── Front (Vue.js)
    └── Temporal Worker (same Docker image as the API, entrypoint bin/worker.php)
```

**DEV environment**: Temporal and Novu are to run on **shared instances**, not locally, as Zitadel already does (Minio has no shared instance: it runs locally, in espace-api's `compose.override.yml`; until Temporal's shared instance exists, its development server runs there too). Goal: avoid running these services on every developer's machine. Only the API, the front, and the worker for `espace.lychen` would run locally, pointing to these shared instances.

> To be documented separately once available: shared DEV instance URLs, procedure for obtaining credentials/namespaces for Temporal, Zitadel, Novu.

### Business domain — Temporal workflows

4 workflows, intentionally separated based on their differing validation business rules.

#### 1. `ValidationAreaRequestWorkflow`

- **Trigger**: `POST` of a `AreaRequest`
- **Role**: checks the seeker profile's completeness and the request's consistency; waits for a human moderation decision if needed (with a timeout)
- **Outcome**: if approved → triggers `MatchingWorkflow`

#### 2. `ValidationAreaProposalWorkflow`

- **Built**: see [Proposal validation](#proposal-validation-validationareaproposalworkflow), triggered by `submit`; the moderator's transitions stay the API's, and nothing signals a `MatchingWorkflow` yet
- **Trigger**: `POST` of a `AreaProposal`
- **Role**: checks area/property information; same moderation logic as above
- **Outcome**: if approved → signals all open `MatchingWorkflow` instances so they re-evaluate their candidates

#### 3. `MatchingWorkflow`

- **Cardinality**: one per approved `AreaRequest`
- **Role**: scans active `AreaProposal` entries, scores each pair, spawns one `MatchLifecycleWorkflow` per relevant candidate
- **Note**: stays alive to process new proposals arriving after it started (via signal from `ValidationAreaProposalWorkflow`)
- **Ends**: when the request is fulfilled or expires

#### 4. `MatchLifecycleWorkflow`

- **Cardinality**: one per `AreaRequest` + `AreaProposal` pair
- **Role**: notifies both parties, manages response deadlines, orchestrates mutual acceptance
- **Ends (success)**: both parties agree → creates the agreement + closes the `AreaRequest`
- **Ends (failure)**: timeout or refusal → terminates silently
- **Built so far**: the pair's state, the `AreaMatch` entity and its Symfony workflow
  ([Contacts](#contacts)), and the workflow itself, one per contact
  ([Contact lifecycle](#contact-lifecycle-matchlifecycleworkflow)): it tells the owner of the
  request and the requester of the acceptance, and expires the unanswered. Not built: the
  agreement's notifications and closing the request, which the parties' `agree` does in the
  API. A contact also exists without a request (the requester asks from a proposal): the
  workflow then has no `AreaRequest` to close.

### Temporal conventions — non-negotiable

- **Payloads = IDs only.** No business data ever travels between workflows/activities — only identifiers (UUIDs of Postgres entities).
- **Source of truth = PostgreSQL.** Business data lives exclusively in the database; Temporal orchestrates, it does not store.
- **Status duplicated in the database.** The status of entities (`AreaRequest`, `AreaProposal`, matches...) is duplicated in Postgres to enable API queries; Temporal activities are responsible for keeping it up to date as the workflow progresses.
- **Notifications = activities only.** All notifications originate exclusively from a Temporal activity, via Novu. Never a direct call to Novu from the API.
- **Images = direct Minio.** `AreaProposal` images are stored in Minio and served directly to the front end (signed or public URLs depending on the bucket) — the API does not proxy the files.

### Implementation implications

When implementing this design:

1. **Activity vs domain logic**: a Temporal PHP activity calls existing (or new) Symfony business services — it should not contain business logic itself, only orchestration + status persistence.
2. **Idempotency**: activities must be idempotent (Temporal retries) — check before writing, don't just write.
3. **Naming**: follow the naming of the 4 workflows above verbatim for any corresponding PHP class (`ValidationAreaRequestWorkflow`, etc.) and their associated activities (`*Activities`).
4. **Signals**: `ValidationAreaProposalWorkflow` → `MatchingWorkflow` communication happens via a signal, not a new workflow execution; document the signal name and its payload (the `AreaProposal` ID) in the code.
5. **Testing**: prefer the Temporal Test Framework (in-memory workflow environment) over relying on the shared instance for unit/PHPUnit tests.

_When a piece of this design is built, move it to [As built](#as-built), with the Workflow ↔
PHP class mapping and the exact names of the Temporal queues it uses._
