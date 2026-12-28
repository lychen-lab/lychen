---
paths:
  - '**/moon.yml'
  - 'templates/**'
  - 'libs/typescript/applications/**'
  - 'libs/vue/applications/**'
---

# Naming and placement

A path gives the moon id, so that each can be found from the other:

- A library sits at `libs/<language>/<name>`, two levels deep, never in a folder under another
  library. `<language>` is `typescript`, `vue`, `php` or `css`, or for configuration and data its
  kind (`vite`, `caddy`, `docker`, `assets`, `events`). `<name>` is a domain (`tera`), a domain
  and a kind (`tera-api`, `tera-api-sdk`) or a concern (`router`, `components-core`). Its moon id
  is `<language>-<name>` (`typescript-tera`, `vue-router`), its package `@lychen/<id>` for
  TypeScript and Vue (`@lychen/vue-router` is not the npm `vue-router`, as `@lychen/vue-i18n` is
  not `vue-i18n`) and `lychen/<name>` for PHP. The one exception: a PHP library's moon id is
  `lychen-php-<name>` (`lychen-php-event-bus`), from which the OpenAPI sync workflow derives each
  PHP SDK's target. The one deeper path: a domain's front, in parts,
  `libs/vue/business/<domain>/<api|core|store>` ([the front's business libraries](api-front-libs.md)),
  id `vue-business-<domain>-<part>`. The generators follow the two-level
  rule, and the `lib-paths` workspace check fails on a library that does not.
- A project sits at `projects/<domain>/<kind>` for a product and at `projects/common/<service>` for
  a shared runtime service; its moon id is the two folder names (`tera-api`, `common-mercure`). The
  one exception: `projects/common/lychen-network`, named after the Docker network it creates, is
  `common-network`. Developer tooling sits at `tools/<name>`, id `<name>` (`workspace-checks`), the
  workflows' own scripts in `.github/scripts` (`github-scripts`). Three projects sit at the top of
  `projects/`, their folder's name as id: `zitadel` and `website`, as moving them would change
  their Dokploy compose paths in every environment, and `storybook`, the component workshop, a
  frontend application of no domain.

- **Library naming**: domain-driven (`tera`, `espace`, `flora`, `funga`, `humu`, `kiro`, `kolo`, `meli`, `myko`, `novi`, `vara`, `robust`).
  `libs/{typescript,assets}/<domain>` and `libs/vue/business/<domain>` arrive with
  `projects/<domain>`: until then a planned application lives in the catalog only (its alias in `libs/typescript/applications`, its feature
  list and texts in `libs/vue/applications`, its cover in `libs/assets/applications`). A domain
  library reads its alias from the catalog, never the reverse. The feature lists stay out of
  `libs/typescript/applications`, which every domain library depends on (editing one would mark
  every app affected); `libs/vue/applications` also keeps, as data, those of the live
  applications that do not show theirs (myko's)
