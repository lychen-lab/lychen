---
paths:
  - '**/*.vue'
  - 'projects/*/{app,website}/**'
  - 'projects/{website,storybook}/**'
  - 'libs/{vue,css,vite,typescript}/**'
  - '.moon/workspace.yml'
---

# Frontend (Vue 3 + Vite + Tailwind CSS)

- **Composition API** with `<script setup lang="ts">` — no Options API
- **Component layers**, lowest first. A library's moon.yml carries its layer's tag, and
  `constraints.tagRelationships` (`.moon/workspace.yml`) checks every `dependsOn` entry,
  development ones included: a library depends only on its own layer and those in brackets.
  - `foundation` [none], no component but the icons: `libs/css/core` (design tokens),
    the framework-free `libs/typescript/*` (but the SDKs, `api-client` and
    `api-sdk-config`), `libs/vue/icons`, `libs/vue/i18n` (set-up, helpers) and the other UI-free
    `libs/vue/*` (`unhead`, `router`, `zitadel`, `api-query`)
  - `ui-core` [foundation]: `libs/vue/components-core` → Base UI (buttons, inputs, dialogs, tables)
  - `ui-shared` [foundation, ui-core], composites on core: `components-extra` (logo, effects,
    kanban, gantt), `components-app` (an app's menus, settings, dialogs), `color-scheme`
  - `ui-website` [foundation, ui-core, ui-shared], the websites' kit: `applications` (Lychen's
    app catalogue), `components-website` (sections, footer, language switch), `layouts`,
    `drawio`, `sustainable-development-goals`
  - `api-sdk` [no rule]: the API SDKs, [TypeScript](api-sdks.md) and [PHP](php-api-sdks.md)
  - `api-client` [foundation, api-sdk]: `libs/typescript/api-client`, the SDKs' client, in a
    layer of its own because its tests run on espace's SDK (exception)
  - `api-front` [foundation, api-client, api-sdk]: the API front libs
    (`libs/vue/business/<api>/api`, see [their own page](api-front-libs.md)), no component
  - `domain` [all of the above but `api-sdk`]: `libs/vue/business/<domain>/core` →
    Domain-specific components (`tera`, `espace`, `myko`), each declaring the data it needs
  - No tag, so no library with a rule may depend on them: `libs/vite/*`, `libs/assets/*`,
    `api-sdk-config` (the SDKs', which have no rule). moon says nothing of a new library without a
    tag: give it its layer's
- **Imports** name the component's folder or file
  (`@lychen/vue-components-core/button/Button.vue`), never a library's root. An icon comes from
  `@lychen/vue-icons/Icon<Name>.vue`, not from `@lucide/vue`
- **Headless components** via Reka UI, styled with Tailwind CSS v4
- **Server state** managed by Tanstack Query; table logic via Tanstack Table
- **Forms** via TanStack Form (`@tanstack/vue-form`): `useForm` in the form, its fields from
  `libs/vue/components-core/form` inside `<Form :form="form">` (`<FormField name>` binds its
  control to `field.state.value`, `field.handleChange`, `field.handleBlur`). A zod schema is a
  validator as is (Standard Schema); TanStack Form never gives its output, so `onSubmit` parses
  the values with it. An error shows once its field is touched or the form submitted. Copy
  `libs/vue/business/myko/core/zone/forms/ZoneForm.vue`: tera's older forms check each field with
  its own schema and submit the raw values
- **Routing** via Vue Router 5; **auth** via Zitadel OIDC. An app's `main.ts` creates its auth
  (`createZitadelAuth(config)` from `libs/vue/zitadel`, from its `VITE_ZITADEL_*`; nothing happens
  on import), gives its token to the API libs (`configureApiClients`, see [API
  SDKs](api-sdks.md)), creates its router from it (`createAppRouter(auth)`, the layout route's
  `meta: auth.protectedRouteMeta`), provides it and awaits `auth.startup(router)` before it
  mounts. Components read it with `useZitadelAuth()`. myko-app wraps it in its own `Auth`, with a
  fake login in development
- **Translations** (vue-i18n, in `fr-FR`, the fallback, and `en-US`; an app starts in the browser's
  language, a website in French). A component reads them with `useI18nExtended` (`libs/vue/i18n`),
  not vue-i18n's `useI18n`. A view's or a component's strings sit in an `i18n/` folder next to it
  (`fr-FR.ts`, `en-US.ts`, and an `index.ts` giving `messages` and `TRANSLATION_KEY`). The labels of
  a domain's entities and codes (properties, states, kinds, permissions, the messages of its
  actions…), which several screens need, live in that domain's core, in the `i18n/` of their entity
  (`libs/vue/business/<domain>/core/<entity>/i18n/`), one composable per family. A new one gives a
  typed function per code, which returns an empty string for a value the front does not know
  (undefined), as myko's `useMushroomLabels` does (`mushroomLogStateLabel(state?)`);
  tera's (`useLandLabels`…) still return the prefixed `t`. Espace's core
  (`libs/vue/business/espace/core`) holds those of a proposal's codes (`useAreaProposalLabels`: kind
  of space, sun, soil, what is expected in return); its other labels still sit in its app's
  `src/i18n/`, those of a land proposal's states in `LandProposalStateBadge`'s own `i18n/`. Every
  `en-US.ts` is typed from the French map next to it (`import type frFr from './fr-FR'`,
  `export default { … } satisfies typeof frFr`), so a missing or extra key fails the typecheck. A
  new map is `.ts`: the older JSON maps cannot carry the type, so the `locale-parity` workspace
  check, which requires it, compares their keys instead
- **Websites** use Vite-SSG for static generation
- **Vite config**: a website's `vite.config.ts` calls `defineSsgViteConfig` (`libs/vite/ssg`), a
  PWA app's `definePwaViteConfig` (`libs/vite/pwa`), and passes only what is its own (`dirname` and
  the port; a PWA's mkcert host, manifest, extra plugins or `overrides` too). Change a shared
  plugin, the mkcert guard or the PWA manifest and workbox options there, never in one project
