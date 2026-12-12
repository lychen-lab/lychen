# lychen/test

The test tooling every Lychen API builds on: the PHPUnit base classes of its functional
and security tests, and the data helpers of its Foundry factories.

- `Lychen\Test\AbstractApiTestCase`: API Platform's `ApiTestCase` with a database reset
  per test (Foundry's `#[ResetDatabase]`), Foundry factories, the Messenger test transports
  and a `browser()` that speaks JSON-LD by default. `commitAndDie()` commits the
  transaction DAMA keeps open and stops, to inspect the database of a failing test.
- `Lychen\Test\TestBrowser`: the Zenstruck `KernelBrowser` the tests drive. `actingAs()`
  reloads the managed entity so the authenticated user takes part in Doctrine's identity
  map, `patch()` sends a JSON merge patch and `addMock()` replaces a service of the test
  container.
- `Lychen\Test\TipTapFaker`: random Tiptap JSON documents (a paragraph of fake text, or
  null) for the rich-text fields of an API's Foundry factories and tests.
- `Lychen\Test\EventExample`: the example body of an event on the bus, from its producer's
  library in `libs/events` (seen at `/events` in the API's containers, see its README).
  `assertMatches()` holds the payload a producer records to it, `body()` / `payload()` give it
  to a consumer's worker, with some fields replaced.

## Wiring an API

1. `moon.yml`: add `lychen-php-test` to `dependsOn` with `scope: development`. Moon's
   sync writes it to `require-dev` and to the `versions` of the `../packages/*` path
   repository of `composer.json`.
2. Run the `composer update lychen/test` the sync prints, to add it to `composer.lock`.
3. `.env.test`: `KERNEL_BROWSER_CLASS=Lychen\Test\TestBrowser` (Zenstruck reads it to
   instantiate the browser; `browser()` refuses any other class).
4. `phpunit.xml.dist`: register DAMA's, Zenstruck Browser's and Foundry's extensions
   (`DAMA\DoctrineTestBundle\PHPUnit\PHPUnitExtension`,
   `Zenstruck\Browser\Test\BrowserExtension`, `Zenstruck\Foundry\PHPUnit\FoundryExtension`).
   Foundry's boots the factories and honours the base class' `#[ResetDatabase]`; there
   are no Foundry traits to use.
5. Tests extend `Lychen\Test\AbstractApiTestCase`, or an API-level subclass of it that
   adds the API's own test traits.

The APIs install it as a link (`symlink: true` on the path repository), and their dev
container mounts `libs/php` at `/packages`: a change to this library is live in them at
once, with no `composer reinstall`.
