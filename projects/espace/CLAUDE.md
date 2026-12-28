# CLAUDE.md — espace.lychen

This file complements the monorepo root `CLAUDE.md`. It applies to all work in `projects/espace/` (`api`, `app`, `website`).

## Required reading before implementation

Before implementing anything in this project, read in full:

- [`docs/espace/architecture.md`](../../docs/espace/architecture.md) — what is built, and the target architecture

This document has two parts:

- **As built**: the three projects and the shared services they use (Zitadel, the central Mercure hub), the API's DTO resources, the listings' lifecycle and moderation (Symfony workflows, one `PATCH` per transition, 404 or 409 but never 403), and the real-time updates through Mercure
- **Target architecture (not implemented)**: the validation and matching process on Temporal, Novu and Minio, with its 4 workflows (`ValidationAreaRequestWorkflow`, `ValidationAreaProposalWorkflow`, `MatchingWorkflow`, `MatchLifecycleWorkflow`) and its Temporal conventions (IDs only between workflows/activities, status duplicated in the database, notifications via activities only, images served directly from Minio). Built of it (see As built): the proposals' photos on Minio, the foundation the workflows run on (the worker, the Temporal client over HTTP, the Novu notifier, the test harness), `ValidationAreaProposalWorkflow`, which notifies a proposal's owner of moderation's decision, and `MatchLifecycleWorkflow`, which notifies a contact's parties and expires it at its deadline

**Do not deviate from these conventions without explicit validation** — they underpin the consistency of the entire `espace` domain. The target's conventions apply to the code that builds it.

## Project structure

```
projects/espace/
├── api/          # Symfony + API Platform (espace-api)
├── app/          # Vue 3 PWA (espace-app)
├── website/      # Static site, Vite-SSG (espace-website)
├── CLAUDE.md     # this file
└── CLAUDE.fr.md  # French translation
```

Its libraries: `libs/vue/business/espace/core` (domain components), `libs/vue/business/espace/api` (endpoint composables), `libs/typescript/espace` (constants), and the generated SDKs `libs/typescript/espace-api-sdk` and `libs/php/espace-api-sdk`.
