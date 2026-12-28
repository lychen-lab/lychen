---
paths:
  - 'projects/*/tests-e2e/**'
  - 'projects/*/api/tests/**'
  - '**/phpunit.xml.dist'
  - 'libs/php/test/**'
  - '**/*.{test,spec}.ts'
  - '.moon/tasks/{tag-playwright,tag-symfony,symfony-ci}.yml'
---

# Testing

**Frontends and TypeScript libraries (Vitest):** a test sits next to the file it tests
(`<name>.test.ts`). One that needs a DOM starts with `// @vitest-environment jsdom`.

```bash
moon run vue-business-myko-core:test                     # Every test of a project
moon run typescript-myko:test -- qr/mushroomLogQr.test.ts # One file, its path from the project's root
```

A path that matches no file passes too (`--passWithNoTests`): check that the test ran.

**E2E (Playwright):** one `projects/<domain>/tests-e2e` project per domain that has a suite (tera
and myko; espace has none), tagged `playwright`
(`.moon/tasks/tag-playwright.yml`), in the frontend stack for `lint`, `format` and `typecheck`
but without its vitest `test` (`workspace.inheritedTasks.exclude`). QG runs every affected
`test-e2e` but tera's, which needs a running stack and a real Zitadel (`runInCI: false`). Tera's
suite also runs Firefox: install it with `npx playwright install chromium firefox`.

```bash
moon run myko-tests-e2e:test-e2e                       # Run a suite (first: npx playwright install chromium)
moon run myko-tests-e2e:test-e2e -- tests/some.spec.ts # Run a single test file
moon run myko-tests-e2e:open                           # Open Playwright UI
moon run myko-tests-e2e:report                         # Open the last HTML report
```

**PHP (PHPUnit)**, in the API's dev container (`.moon/tasks/tag-symfony.yml`), from anywhere in
the repository; replace `tera-api` with any API's id:

```bash
moon run tera-api:test                                   # Run the whole suite (local only)
moon run tera-api:test -- tests/Functional/SomeTest.php  # Run a single test file
moon run tera-api:test -- --filter testMethodName        # Run a single test method
moon run tera-api:test-functional                        # Run the unit and functional suites, as the CI does
moon run tera-api:test-security                          # Run the security suite, as the CI does
moon run tera-api:load-fixtures                          # Purge the dev database, load the fixtures
```

Arguments after `--` are appended to the phpunit command. `test-functional` and `test-security`
already select their suites, so give a single file to `test`.

An API's tests sit in `tests/Unit` (no kernel, no database), `tests/Functional` or
`tests/Security`, each a testsuite of its `phpunit.xml.dist` (helpers elsewhere, e.g.
`tests/Utils`). Declare a suite once its directory exists: PHPUnit 13 stops on a missing one.
The CI runs them by suite (`test-functional` already selects `unit`): the `phpunit-suites`
workspace check (`tools/workspace-checks`) fails on a test that no suite the QG runs covers, and
on a task that runs PHPUnit in CI outside the QG's test matrix.
