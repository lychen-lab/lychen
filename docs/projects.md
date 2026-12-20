# Projects

Generated from `moon query projects` by `moon run workspace-checks:project-catalogue`: edit the
moon.yml files and rerun it, never this file. The `project-catalogue` workspace check fails
when this file is out of date or a project has no description.

The moon projects of the monorepo, by folder, each with the `project.description`, `layer`,
`stack` and `tags` of its moon.yml. The libraries' layer tags (`foundation`, `ui-core`…) are
the component layers of [docs/conventions/frontend.md](conventions/frontend.md).

## Applications: `projects/`

| Project           | Description                                                                           | Path                                                                 | Layer       | Stack    | Tags                                                  |
| ----------------- | ------------------------------------------------------------------------------------- | -------------------------------------------------------------------- | ----------- | -------- | ----------------------------------------------------- |
| `common-network`  | Creates lychen-network, the Docker network the local compose stacks join (local only) | [projects/common/lychen-network](../projects/common/lychen-network/) | automation  | backend  |                                                       |
| `common-mailpit`  | Mailpit, the SMTP server and web UI that catch the local APIs' mail (local only)      | [projects/common/mailpit](../projects/common/mailpit/)               | automation  | backend  | compose-local                                         |
| `common-mco`      | PostgreSQL MCO stack (POC): pgwatch, Grafana, PoWA and Databasus; local only          | [projects/common/mco](../projects/common/mco/)                       | automation  | backend  | compose-local                                         |
| `common-mercure`  | The central Mercure hub: every API's real-time updates, each on its own path prefix   | [projects/common/mercure](../projects/common/mercure/)               | application | backend  | compose-local, dokploy                                |
| `common-rabbitmq` | The central RabbitMQ broker of the event bus: a topic exchange, a queue per service   | [projects/common/rabbitmq](../projects/common/rabbitmq/)             | application | backend  | compose-local, dokploy                                |
| `espace-api`      | Espace's Symfony API: cultivation area proposals and requests, and their activities   | [projects/espace/api](../projects/espace/api/)                       | application | backend  | symfony, docker, dokploy, version, compose-local, mco |
| `espace-app`      | Espace's Vue PWA: find, propose or request a cultivation space                        | [projects/espace/app](../projects/espace/app/)                       | application | frontend | pwa, asset, docker, dokploy, version                  |
| `espace-website`  | Espace's static website (SSG)                                                         | [projects/espace/website](../projects/espace/website/)               | application | frontend | ssg, asset, docker, dokploy, version                  |
| `flora-api`       | Flora's Symfony API: the plant catalogue, seed libraries and seed lots                | [projects/flora/api](../projects/flora/api/)                         | application | backend  | symfony, docker, dokploy, version, compose-local, mco |
| `funga-api`       | Funga's Symfony API: the reference of the fungus species; not deployed yet            | [projects/funga/api](../projects/funga/api/)                         | application | backend  | symfony, docker, compose-local                        |
| `myko-api`        | Myko's Symfony API: mushroom logs, inoculations and harvests; not deployed yet        | [projects/myko/api](../projects/myko/api/)                           | application | backend  | symfony, docker, compose-local                        |
| `myko-app`        | Myko's Vue PWA for mushroom growers: logs, harvests, QR labels; not deployed yet      | [projects/myko/app](../projects/myko/app/)                           | application | frontend | pwa, asset, docker                                    |
| `myko-tests-e2e`  | Playwright E2E suite of myko-app: its dev server, a fake login, an in-memory API      | [projects/myko/tests-e2e](../projects/myko/tests-e2e/)               | automation  | frontend | playwright                                            |
| `robust-website`  | Robust's static website (SSG); parked, not deployed                                   | [projects/robust/website](../projects/robust/website/)               | application | frontend | ssg, asset                                            |
| `storybook`       | Storybook, the workshop of the Vue component libraries; local only, not deployed      | [projects/storybook](../projects/storybook/)                         | application | frontend |                                                       |
| `tera-api`        | Tera's Symfony API: lands, areas, greenhouses, members, roles, tasks, harvests        | [projects/tera/api](../projects/tera/api/)                           | application | backend  | symfony, docker, dokploy, version, compose-local, mco |
| `tera-app`        | Tera's Vue PWA for sharing and running cultivated land; parked, not deployed          | [projects/tera/app](../projects/tera/app/)                           | application | frontend | pwa, asset                                            |
| `tera-tests-e2e`  | Playwright E2E suite of tera-app, on a running stack and a real Zitadel; local only   | [projects/tera/tests-e2e](../projects/tera/tests-e2e/)               | automation  | frontend | playwright                                            |
| `tera-website`    | Tera's static website (SSG); parked, not deployed                                     | [projects/tera/website](../projects/tera/website/)                   | application | frontend | ssg, asset                                            |
| `website`         | Lychen's main website (SSG): mission, charter, team, partnerships, careers, apps      | [projects/website](../projects/website/)                             | application | frontend | ssg, asset, docker, dokploy, version                  |
| `zitadel`         | The self-hosted Zitadel identity provider of every app and API                        | [projects/zitadel](../projects/zitadel/)                             | application | backend  | dokploy                                               |

## Libraries: `libs/assets/`

| Project                                | Description                                                                           | Path                                                                                       | Layer   | Stack | Tags |
| -------------------------------------- | ------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------ | ------- | ----- | ---- |
| `assets-applications`                  | The applications catalog's covers, one image per application, planned ones included   | [libs/assets/applications](../libs/assets/applications/)                                   | library |       |      |
| `assets-lychen`                        | Lychen's logos and favicon, linked into public/lychen/ by every frontend tagged asset | [libs/assets/lychen](../libs/assets/lychen/)                                               | library |       |      |
| `assets-myko`                          | Myko's favicon and PWA icons, linked into myko-app's public/icons                     | [libs/assets/myko](../libs/assets/myko/)                                                   | library |       |      |
| `assets-sustainable-development-goals` | The icons of the 17 UN Sustainable Development Goals (en, fr), linked by the website  | [libs/assets/sustainable-development-goals](../libs/assets/sustainable-development-goals/) | library |       |      |
| `assets-tera`                          | Tera's favicon and PWA icons, linked into tera-app's public/icons                     | [libs/assets/tera](../libs/assets/tera/)                                                   | library |       |      |

## Libraries: `libs/caddy/`

| Project         | Description                                                                  | Path                                         | Layer   | Stack | Tags |
| --------------- | ---------------------------------------------------------------------------- | -------------------------------------------- | ------- | ----- | ---- |
| `caddy-pwa`     | The Caddyfile of the PWA frontends that build an image (tags pwa and docker) | [libs/caddy/pwa](../libs/caddy/pwa/)         | library |       |      |
| `caddy-ssg`     | The Caddyfile of the SSG frontends that build an image (tags ssg and docker) | [libs/caddy/ssg](../libs/caddy/ssg/)         | library |       |      |
| `caddy-symfony` | The Caddyfiles of every Symfony API                                          | [libs/caddy/symfony](../libs/caddy/symfony/) | library |       |      |

## Libraries: `libs/css/`

| Project    | Description                                                               | Path                               | Layer   | Stack | Tags       |
| ---------- | ------------------------------------------------------------------------- | ---------------------------------- | ------- | ----- | ---------- |
| `css-core` | Every frontend's Tailwind CSS entry: design tokens, base styles and fonts | [libs/css/core](../libs/css/core/) | library |       | foundation |

## Libraries: `libs/docker/`

| Project           | Description                                                                         | Path                                             | Layer   | Stack | Tags |
| ----------------- | ----------------------------------------------------------------------------------- | ------------------------------------------------ | ------- | ----- | ---- |
| `docker-frontend` | The Dockerfile of every frontend that builds an image (Caddy), and its entrypoint   | [libs/docker/frontend](../libs/docker/frontend/) | library |       |      |
| `docker-symfony`  | The Dockerfile of every Symfony API, with the PHP settings and entrypoint it copies | [libs/docker/symfony](../libs/docker/symfony/)   | library |       |      |

## Libraries: `libs/events/`

| Project        | Description                                                                          | Path                                       | Layer   | Stack | Tags |
| -------------- | ------------------------------------------------------------------------------------ | ------------------------------------------ | ------- | ----- | ---- |
| `events-flora` | Example body of each event flora-api publishes, read by its tests and its consumers' | [libs/events/flora](../libs/events/flora/) | library |       |      |
| `events-tera`  | Example body of each event tera-api publishes, read by its tests and its consumers'  | [libs/events/tera](../libs/events/tera/)   | library |       |      |

## Libraries: `libs/php/`

| Project                     | Description                                                                           | Path                                                   | Layer         | Stack | Tags              |
| --------------------------- | ------------------------------------------------------------------------------------- | ------------------------------------------------------ | ------------- | ----- | ----------------- |
| `lychen-php-api`            | API Platform building blocks of the APIs: DTO resources, uuid relations, workflows    | [libs/php/api](../libs/php/api/)                       | library       |       | composer          |
| `lychen-php-api-sdk-config` | The PHP SDKs' JanePHP generator: shared configuration and the image it runs from      | [libs/php/api-sdk-config](../libs/php/api-sdk-config/) | configuration |       |                   |
| `lychen-php-config`         | The Symfony configuration every API shares, imported file by file by each API         | [libs/php/config](../libs/php/config/)                 | library       |       | composer          |
| `lychen-php-espace-api-sdk` | The PHP SDK of espace-api, generated by JanePHP, for the APIs that call it            | [libs/php/espace-api-sdk](../libs/php/espace-api-sdk/) | library       |       | api-sdk, composer |
| `lychen-php-event-bus`      | Events between the APIs over RabbitMQ: transactional outbox, idempotent inbox         | [libs/php/event-bus](../libs/php/event-bus/)           | library       |       | composer          |
| `lychen-php-fixtures`       | The frozen ids through which an API's fixtures refer to another API's data            | [libs/php/fixtures](../libs/php/fixtures/)             | library       |       | composer          |
| `lychen-php-flora-api-sdk`  | The PHP SDK of flora-api, generated by JanePHP, for the APIs that call it             | [libs/php/flora-api-sdk](../libs/php/flora-api-sdk/)   | library       |       | api-sdk, composer |
| `lychen-php-funga-api-sdk`  | The PHP SDK of funga-api, generated by JanePHP, for the APIs that call it             | [libs/php/funga-api-sdk](../libs/php/funga-api-sdk/)   | library       |       | api-sdk, composer |
| `lychen-php-model`          | Doctrine building blocks of the APIs' entities: identifiers, timestamps, position     | [libs/php/model](../libs/php/model/)                   | library       |       | composer          |
| `lychen-php-myko-api-sdk`   | The PHP SDK of myko-api, generated by JanePHP, for the APIs that call it              | [libs/php/myko-api-sdk](../libs/php/myko-api-sdk/)     | library       |       | api-sdk, composer |
| `lychen-php-tera-api-sdk`   | The PHP SDK of tera-api, generated by JanePHP, for the APIs that call it              | [libs/php/tera-api-sdk](../libs/php/tera-api-sdk/)     | library       |       | api-sdk, composer |
| `lychen-php-test`           | The APIs' shared test tooling: PHPUnit base classes and Foundry data helpers          | [libs/php/test](../libs/php/test/)                     | library       |       | composer          |
| `lychen-php-zitadel`        | The APIs' Zitadel sign-in (authenticator, user provider, user entity) and API clients | [libs/php/zitadel](../libs/php/zitadel/)               | library       |       | composer          |

## Libraries: `libs/typescript/`

| Project                           | Description                                                                                            | Path                                                                             | Layer         | Stack    | Tags       |
| --------------------------------- | ------------------------------------------------------------------------------------------------------ | -------------------------------------------------------------------------------- | ------------- | -------- | ---------- |
| `typescript-api-client`           | The API SDKs' client: createApiClient, interceptors, bearer token, error readers                       | [libs/typescript/api-client](../libs/typescript/api-client/)                     | library       | frontend | api-client |
| `typescript-api-mapping`          | Framework-free mapping helpers between API Platform's JSON and the front model                         | [libs/typescript/api-mapping](../libs/typescript/api-mapping/)                   | library       | frontend | foundation |
| `typescript-api-sdk-config`       | The @hey-api/openapi-ts configuration shared by the TypeScript API SDKs                                | [libs/typescript/api-sdk-config](../libs/typescript/api-sdk-config/)             | configuration | frontend |            |
| `typescript-applications`         | The applications catalog: every Lychen application's alias and state, its types                        | [libs/typescript/applications](../libs/typescript/applications/)                 | library       | frontend | foundation |
| `typescript-constants`            | The association's constants: contact emails, legal information, external links                         | [libs/typescript/constants](../libs/typescript/constants/)                       | library       | frontend | foundation |
| `typescript-espace`               | Espace's domain constants and logic: the links of its forms, the rules of a contact (mise en relation) | [libs/typescript/espace](../libs/typescript/espace/)                             | library       | frontend | foundation |
| `typescript-espace-api-sdk`       | The TypeScript SDK of espace-api, generated by @hey-api/openapi-ts                                     | [libs/typescript/espace-api-sdk](../libs/typescript/espace-api-sdk/)             | library       | frontend | api-sdk    |
| `typescript-flora-api-sdk`        | The TypeScript SDK of flora-api, generated by @hey-api/openapi-ts                                      | [libs/typescript/flora-api-sdk](../libs/typescript/flora-api-sdk/)               | library       | frontend | api-sdk    |
| `typescript-front-model-business` | The front's business model, one for every API: the concepts components type against                    | [libs/typescript/front-model-business](../libs/typescript/front-model-business/) | library       | frontend | foundation |
| `typescript-funga-api-sdk`        | The TypeScript SDK of funga-api, generated by @hey-api/openapi-ts                                      | [libs/typescript/funga-api-sdk](../libs/typescript/funga-api-sdk/)               | library       | frontend | api-sdk    |
| `typescript-myko`                 | Myko's framework-free domain logic: species, harvests, labels, QR codes, scanning                      | [libs/typescript/myko](../libs/typescript/myko/)                                 | library       | frontend | foundation |
| `typescript-myko-api-sdk`         | The TypeScript SDK of myko-api, generated by @hey-api/openapi-ts                                       | [libs/typescript/myko-api-sdk](../libs/typescript/myko-api-sdk/)                 | library       | frontend | api-sdk    |
| `typescript-tera`                 | Tera's domain constants: its application alias and its features                                        | [libs/typescript/tera](../libs/typescript/tera/)                                 | library       | frontend | foundation |
| `typescript-tera-api-sdk`         | The TypeScript SDK of tera-api, generated by @hey-api/openapi-ts                                       | [libs/typescript/tera-api-sdk](../libs/typescript/tera-api-sdk/)                 | library       | frontend | api-sdk    |
| `typescript-utils`                | Framework-free helpers: Tailwind class merging (cn), the ObjectValues type                             | [libs/typescript/utils](../libs/typescript/utils/)                               | library       | frontend | foundation |

## Libraries: `libs/vite/`

| Project    | Description                                                                    | Path                               | Layer   | Stack    | Tags |
| ---------- | ------------------------------------------------------------------------------ | ---------------------------------- | ------- | -------- | ---- |
| `vite-pwa` | What every PWA app shares: its Vite configuration (definePwaViteConfig)        | [libs/vite/pwa](../libs/vite/pwa/) | library | frontend |      |
| `vite-ssg` | What every SSG website shares: Vite configuration, vite-ssg options, app entry | [libs/vite/ssg](../libs/vite/ssg/) | library | frontend |      |

## Libraries: `libs/vue/`

| Project                             | Description                                                                                                                                                                              | Path                                                                                 | Layer   | Stack    | Tags       |
| ----------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------ | ------- | -------- | ---------- |
| `vue-api-query`                     | What endpoint composables share: Tanstack option types, cache keys, Mercure stream                                                                                                       | [libs/vue/api-query](../libs/vue/api-query/)                                         | library | frontend | foundation |
| `vue-applications`                  | The applications catalog's UI (cards, titles, states) and its unshown feature lists                                                                                                      | [libs/vue/applications](../libs/vue/applications/)                                   | library | frontend | ui-website |
| `vue-color-scheme`                  | The light and dark colour schemes: the user's preferred one and its toggle                                                                                                               | [libs/vue/color-scheme](../libs/vue/color-scheme/)                                   | library | frontend | ui-shared  |
| `vue-components-app`                | Composites of an app's screens (Tera's): apps menu, badges, settings, dialogs                                                                                                            | [libs/vue/components-app](../libs/vue/components-app/)                               | library | frontend | ui-shared  |
| `vue-components-core`               | The base UI components (Reka UI, Tailwind): buttons, inputs, forms, dialogs, tables                                                                                                      | [libs/vue/components-core](../libs/vue/components-core/)                             | library | frontend | ui-core    |
| `vue-components-extra`              | Composites on the base components: the Lychen logo, visual effects, kanban, Gantt                                                                                                        | [libs/vue/components-extra](../libs/vue/components-extra/)                           | library | frontend | ui-shared  |
| `vue-components-website`            | The websites' sections and pages: hero, footer, language switch, legal pages                                                                                                             | [libs/vue/components-website](../libs/vue/components-website/)                       | library | frontend | ui-website |
| `vue-drawio`                        | The sites' diagrams, rendered by the diagrams.net viewer from their .drawio sources                                                                                                      | [libs/vue/drawio](../libs/vue/drawio/)                                               | library | frontend | ui-website |
| `vue-espace`                        | Espace's domain components: land proposal card, form, badge, gallery, characteristics, rules, host, photo editor and search filters, land request card, the labels of a proposal's codes | [libs/vue/espace](../libs/vue/espace/)                                               | library | frontend | domain     |
| `vue-espace-api`                    | The front's only access to espace-api: one Tanstack Query composable per endpoint                                                                                                        | [libs/vue/espace-api](../libs/vue/espace-api/)                                       | library | frontend | api-front  |
| `vue-flora-api`                     | The front's only access to flora-api: one Tanstack Query composable per endpoint                                                                                                         | [libs/vue/flora-api](../libs/vue/flora-api/)                                         | library | frontend | api-front  |
| `vue-i18n`                          | The frontends' vue-i18n set-up: SPA and SSG configs, formats, locale guard, helpers                                                                                                      | [libs/vue/i18n](../libs/vue/i18n/)                                                   | library | frontend | foundation |
| `vue-icons`                         | The icon components (Icon\*.vue) of every frontend                                                                                                                                       | [libs/vue/icons](../libs/vue/icons/)                                                 | library | frontend | foundation |
| `vue-layouts`                       | Page layouts: in-app with side navigation, main website, application websites                                                                                                            | [libs/vue/layouts](../libs/vue/layouts/)                                             | library | frontend | ui-website |
| `vue-myko`                          | Myko's domain components (forms, QR codes, label sheets) and the labels of its codes                                                                                                     | [libs/vue/myko](../libs/vue/myko/)                                                   | library | frontend | domain     |
| `vue-myko-api`                      | The front's only access to myko-api: one Tanstack Query composable per endpoint                                                                                                          | [libs/vue/myko-api](../libs/vue/myko-api/)                                           | library | frontend | api-front  |
| `vue-router`                        | The SSG websites' router configuration: optional locale segment, scroll behaviour                                                                                                        | [libs/vue/router](../libs/vue/router/)                                               | library | frontend | foundation |
| `vue-sustainable-development-goals` | The 17 UN Sustainable Development Goals, their texts and icons, for a page to list                                                                                                       | [libs/vue/sustainable-development-goals](../libs/vue/sustainable-development-goals/) | library | frontend | ui-website |
| `vue-tera`                          | Tera's domain components (lands, members, roles, tasks…) and the labels of its codes                                                                                                     | [libs/vue/tera](../libs/vue/tera/)                                                   | library | frontend | domain     |
| `vue-tera-api`                      | The front's only access to tera-api: one Tanstack Query composable per endpoint                                                                                                          | [libs/vue/tera-api](../libs/vue/tera-api/)                                           | library | frontend | api-front  |
| `vue-unhead`                        | useExtendedHead: a page's title, SEO and Open Graph tags, localized links (unhead)                                                                                                       | [libs/vue/unhead](../libs/vue/unhead/)                                               | library | frontend | foundation |
| `vue-zitadel`                       | Zitadel sign-in for the apps: createZitadelAuth() in main.ts, then useZitadelAuth()                                                                                                      | [libs/vue/zitadel](../libs/vue/zitadel/)                                             | library | frontend | foundation |

## Tooling: `.github/`

| Project          | Description                                                             | Path                                   | Layer | Stack    | Tags |
| ---------------- | ----------------------------------------------------------------------- | -------------------------------------- | ----- | -------- | ---- |
| `github-scripts` | The workflows' Node scripts: the scope check of Myko's night agent (QG) | [.github/scripts](../.github/scripts/) | tool  | frontend |      |

## Tooling: `tools/`

| Project            | Description                                                                     | Path                                                 | Layer | Stack    | Tags |
| ------------------ | ------------------------------------------------------------------------------- | ---------------------------------------------------- | ----- | -------- | ---- |
| `workspace-checks` | Repository-wide structural checks (its lint) and the docs/projects.md generator | [tools/workspace-checks](../tools/workspace-checks/) | tool  | frontend |      |
