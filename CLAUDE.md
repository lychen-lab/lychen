# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Lychen is an environmental and agricultural symbiosis platform connecting food producers, consumers, researchers, and local communities. It is a **monorepo managed by [Moonrepo](https://moonrepo.dev/)** with multiple frontend apps and backend APIs organized by domain.

## Conventions

The rules of the repository, for people and agents alike, sit in `docs/conventions/`, one file per
topic. Claude Code reads each one through its import below: change a rule in its file, never here,
and give a new file its import.

- How to run moon, the tasks every project has, what CI runs and redoes: @docs/conventions/tasks.md
- Tool versions, `yarn.lock`, the catalog and the Yarn constraints: @docs/conventions/toolchain.md
- Playwright and PHPUnit: @docs/conventions/testing.md
- Where a project or a library goes, its moon id and its package name: @docs/conventions/naming-and-placement.md
- The Vue side: component layers, server state, forms, auth, translations, Vite: @docs/conventions/frontend.md
- The Symfony side: API Platform, events, fixtures, Mercure, databases, a new API: @docs/conventions/backend.md
- The TypeScript SDKs, and the client they share: @docs/conventions/api-sdks.md
- The PHP SDKs, through which an API calls another: @docs/conventions/php-api-sdks.md
- The front's business model and the endpoint composables: @docs/conventions/api-front-libs.md
- Where a dependency is declared, and what moon writes from it: @docs/conventions/monorepo-wiring.md
- TypeScript, YAML, Prettier, the order of a Vue component: @docs/conventions/code-style.md

`docs/README.md` indexes every document, with what each one is worth (norm, runbook, proposal…).
`docs/getting-started.md` runs the stack locally and holds the one registry of local ports,
`docs/adding-an-api.md` every step of a new API.

## Repository Structure

Every moon project, with what it is for, its layer, stack and tags, is listed in
[`docs/projects.md`](docs/projects.md), generated from each moon.yml's `project.description` by
`moon run workspace-checks:project-catalogue` (the `project-catalogue` workspace check fails when
it is out of date or a project has no description). The map below gives the folders:

```
/projects          # Applications (the things that run)
  /tera            # Main agricultural platform
    /CLAUDE.md     # Tera's projects and libraries, and what to read before changing them
    /api           # Symfony REST API (PHP). Read docs/tera/architecture.md (DTO resources, voters, uuids) before changing it.
    /app           # Vue 3 SPA (PWA)
    /website       # Static marketing site (SSG)
    /tests-e2e     # Playwright E2E tests
  /espace          # Another domain product (api/app/website, same structure as tera)
    /CLAUDE.md     # Project-specific context, read it before working in this project. It points to docs/espace/architecture.md: what is built (DTO resources, listing lifecycle and moderation, Mercure, the photos on Minio, the Temporal worker and Novu foundation, the proposals' validation and contact lifecycle workflows), then the rest of the target Temporal/Novu design, not implemented yet.
  /flora           # Flora domain (API only)
    /CLAUDE.md     # Flora's projects and libraries, and what to read before changing them
  /funga           # Funga domain, the fungus species (API only)
    /CLAUDE.md     # Funga's projects and libraries, and what to read before changing them
  /myko            # Mushroom cultivation (api/app). Read projects/myko/CLAUDE.md and docs/myko/spec.fr.md first.
  /robust          # Robust, a catalog application (a territory's local actors): its marketing site only (SSG, parked)
  /storybook       # Component workshop (Storybook 10)
  /website         # Main Lychen website (SSG)
  /zitadel         # Self-hosted Zitadel identity provider (Dokploy-deployed)
  /common          # Shared infra: central RabbitMQ, central Mercure hub, mailpit, MCO, lychen-network (README.md: deployed or local only)

/libs              # Reusable libraries
  /css/core        # Tailwind design tokens, and the fonts (emitted by each frontend's Vite build)
  /typescript/     # TypeScript libraries, incl. the API SDKs (<api>-api-sdk), their client (api-client), the front's business model (front-model-business), api-mapping and the applications catalog (applications: every application's alias and the catalog's types)
  /vue/            # Vue component/composable libraries, incl. each domain's lib (tera, myko: its components and the labels of its codes), each API's front lib (<api>-api), api-query, the catalog's UI (applications, with the feature lists no frontend shows yet) and drawio (the sites' diagrams, rendered from their diagrams/*.drawio sources)
  /php/            # PHP/Symfony bundles and libraries, the APIs' PHP SDKs (<api>-api-sdk) and their generator's configuration (api-sdk-config)
  /assets/         # Shared brand/content assets per domain (logos, icons) and the catalog's covers (applications), linked into the public/ of `asset` frontends by assets-sync (.moon/tasks/tag-asset.yml)
  /events/         # Example body (JSON) of each event a domain publishes on the bus, read by the tests of its producer and consumers, see its README
  /vite/           # The frontends' Vite configs, called from each vite.config.ts: ssg (defineSsgViteConfig, SSG scaffold), pwa (definePwaViteConfig)
  /caddy/          # Shared Caddyfiles (pwa, ssg, symfony), see its README
  /docker/         # Shared Dockerfiles (frontend image, Symfony APIs' image)

/docs              # Long-form docs (deployment, decisions, audits) and one folder per domain, docs/<domain>/ (tera, espace, myko). README.md is their index and says in which language they are written
  /conventions     # The rules of the repository, imported above

/templates         # `moon generate` templates (api-sdk, php-api-sdk, typescript-lib, vue-lib); no API template (docs/adding-an-api.md)

/tools             # Repository tooling
  /workspace-checks # Repository-wide checks (moon project, run by the QG Lint job) and the docs/projects.md generator
  /phpstan         # The one PHPStan toolset: the APIs' lint and the editor's image (.moon/scripts/phpstan.sh)

/.moon             # Moonrepo configuration
  workspace.yml    # Workspace constraints, VCS hooks
  toolchains.yml   # Node, Yarn, TypeScript, Composer settings
  hooks/           # Git hooks moon writes from workspace.yml (never edit them; their scripts sit in scripts/)
  tasks/           # Shared task definitions (assets-library.yml, frontend.yml, frontend-docker.yml, php.yml, php-api-sdk.yml, symfony-ci.yml, symfony-docker.yml, typescript.yml, tag-*.yml)

/.github           # GitHub configuration: workflows, their composite actions (actions/)
  /scripts         # The workflows' Node scripts (moon project github-scripts: Myko's scope check, linted and formatted like any JS project)
```
