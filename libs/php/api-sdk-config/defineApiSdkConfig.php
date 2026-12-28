<?php

// The single JanePHP configuration of the PHP SDKs (libs/php/<api>-api-sdk), so that every SDK
// exposes the same client, as libs/typescript/api-sdk-config is for the TypeScript ones. An
// SDK's jane-openapi.php only names its API and its spec:
//
//   use function Lychen\ApiSdkConfig\defineApiSdkConfig;
//
//   require_once __DIR__.'/../api-sdk-config/defineApiSdkConfig.php';
//
//   return defineApiSdkConfig(
//       api: 'tera',
//       input: '../../../projects/tera/api/openapi_docs.json',
//   );
//
// jane-openapi runs from the image of this directory (.moon/scripts/jane-openapi.sh), with the
// repository mounted at its own path, the SDK library as working directory (a relative input
// resolves against it) and no network. `jane-openapi.sh --input <url or path>`, which
// generate-api-from-url runs, replaces the input (API_SDK_INPUT, a URL fetched on the host)
// and keeps the rest of this configuration.

namespace Lychen\ApiSdkConfig;

use Symfony\Component\Yaml\Yaml;

/**
 * @param string $api   the API's name, in kebab-case (`tera`): the SDK's classes are in
 *                      `Lychen\<Api>ApiSdk\Generated` (`Lychen\TeraApiSdk\Generated\Client`),
 *                      written to `generated/`
 * @param string $input the OpenAPI spec: a path relative to the SDK library (the file a
 *                      monorepo API's export-openapi writes)
 *
 * @return array<string, mixed> the configuration jane-openapi reads
 */
function defineApiSdkConfig(string $api, string $input): array
{
    if (1 !== preg_match('/^[a-z][a-z0-9]*(?:-[a-z0-9]+)*$/', $api)) {
        throw new \InvalidArgumentException(\sprintf('defineApiSdkConfig: api must be kebab-case (e.g. "tera"), got "%s".', $api));
    }

    $input = getenv('API_SDK_INPUT') ?: $input;
    if (1 === preg_match('#^https?://#', $input)) {
        throw new \InvalidArgumentException(\sprintf('defineApiSdkConfig: the generator has no network, so it cannot read "%s". Give the URL to jane-openapi.sh --input, which fetches it (an SDK of an API outside the monorepo adds it to its generate-api args).', $input));
    }
    $raw = file_get_contents($input);
    if (false === $raw) {
        throw new \RuntimeException(\sprintf('defineApiSdkConfig: cannot read the spec "%s".', $input));
    }
    // Maps as objects, not arrays: re-encoded, an empty array would turn each `{}` of the spec
    // (an operation's `links`, an untyped schema) into `[]`.
    $spec = str_starts_with(ltrim($raw), '{')
        ? json_decode($raw, flags: \JSON_THROW_ON_ERROR)
        : Yaml::parse($raw, Yaml::PARSE_OBJECT_FOR_MAP);
    patchSpec($spec);

    // Jane reads the patched copy, which lives only as long as the container.
    $patched = \sprintf('%s/%s-api.openapi.json', sys_get_temp_dir(), $api);
    file_put_contents($patched, json_encode($spec, \JSON_THROW_ON_ERROR | \JSON_UNESCAPED_SLASHES));

    $namespace = implode('', array_map(ucfirst(...), explode('-', $api)));

    return [
        'openapi-file' => $patched,
        'namespace' => \sprintf('Lychen\%sApiSdk\Generated', $namespace),
        'directory' => getcwd().'/generated',
        // generated/ is rewritten as a whole, as the TypeScript SDKs' generated/<api>-api/.
        'clean-generated' => true,
        // The monorepo's php-cs-fixer leaves generated/ alone (/.php-cs-fixer.php).
        'use-fixer' => false,
        // Types as the spec gives them: nullable only where it says so. A property a response
        // leaves out stays uninitialized: read it with `??` or isset().
        'strict' => true,
        // Every call answers or throws: a documented error status throws its own exception
        // (ApiPlantsUuidGetNotFoundException, a NotFoundException), any other non-2xx a
        // BadResponseException. Each carries the response (getResponse()).
        'throw-unexpected-status-code' => true,
        'generate-error-exceptions' => true,
        // Jane defers a GET until its result is first read (a lazy ghost), which would also
        // defer its exception there, out of the caller's try. Sent at the call instead.
        'default-fetch-mode' => 'eager',
    ];
}

/**
 * Makes the spec one Jane generates a client of that the APIs read as their frontends' clients.
 */
function patchSpec(\stdClass $spec): void
{
    // API Platform 5 exports OpenAPI 3.2, Jane reads up to 3.1. The specs use nothing 3.1 lacks,
    // which this checks for the one 3.2 addition Jane would drop without a word: operations
    // outside the fixed methods (`query`, additionalOperations).
    if (version_compare((string) ($spec->openapi ?? ''), '3.2.0', '>=')) {
        foreach ($spec->paths ?? [] as $path => $item) {
            if (isset($item->query) || isset($item->additionalOperations)) {
                throw new \RuntimeException(\sprintf('defineApiSdkConfig: %s has an OpenAPI 3.2 operation (query or additionalOperations), which Jane cannot generate.', $path));
            }
        }
        $spec->openapi = '3.1.0';
    }

    foreach ($spec->paths ?? [] as $item) {
        if (isset($item->parameters)) {
            $item->parameters = mergeArrayFilterTwins($item->parameters);
            patchParameters($item->parameters);
        }
        foreach (['get', 'put', 'post', 'delete', 'options', 'head', 'patch', 'trace'] as $method) {
            if (isset($item->{$method}->parameters)) {
                $item->{$method}->parameters = mergeArrayFilterTwins($item->{$method}->parameters);
                patchParameters($item->{$method}->parameters);
            }
        }
    }
    patchParameters($spec->components->parameters ?? []);
}

/**
 * API Platform documents each filter twice, `city` for one value and `city[]` for several. Jane
 * folds the two into one `city` argument but sends any value as `city[]` (`city[]=a`), which a
 * filter that only reads a string ignores: the sort of `order[createdAt]`. Both become the one
 * `city` parameter here, of either type, which patchParameters has sent as `city=a` or
 * `city[0]=a&city[1]=b`, what every filter reads.
 *
 * @param list<\stdClass> $parameters the parameters of an operation or a path item
 *
 * @return list<\stdClass>
 */
function mergeArrayFilterTwins(array $parameters): array
{
    $isQuery = static fn (\stdClass $parameter): bool => 'query' === ($parameter->in ?? null) && isset($parameter->schema);
    $isArray = static fn (\stdClass $parameter): bool => 'array' === ($parameter->schema->type ?? null);

    $single = [];
    foreach ($parameters as $parameter) {
        if ($isQuery($parameter) && !$isArray($parameter)) {
            $single[$parameter->name ?? ''] = $parameter;
        }
    }

    $merged = [];
    foreach ($parameters as $parameter) {
        $name = (string) ($parameter->name ?? '');
        $twin = str_ends_with($name, '[]') ? ($single[substr($name, 0, -2)] ?? null) : null;
        if (null !== $twin && $isQuery($parameter) && $isArray($parameter)) {
            $twin->schema->type = array_values(array_unique([...(array) ($twin->schema->type ?? 'string'), 'array']));
            $twin->schema->items = $parameter->schema->items ?? new \stdClass();
            continue;
        }
        $merged[] = $parameter;
    }

    return $merged;
}

/**
 * @param list<\stdClass>|\stdClass $parameters a list of parameters, or the map of components.parameters
 */
function patchParameters(array|\stdClass $parameters): void
{
    foreach ((array) $parameters as $parameter) {
        if ('query' !== ($parameter->in ?? null)) {
            continue;
        }
        // An array filter must reach PHP as a list. Jane writes an exploded `form` array as
        // `city=a&city=b`, of which PHP keeps the last only, and a `deepObject` one as
        // `city[0]=a&city[1]=b` (one value as `city=a`). Under a name that ends with `[]` (a
        // filter without its twin), `form` gives `city[]=a&city[]=b` and `deepObject` would add an
        // index after the `[]`.
        if (\in_array('array', (array) ($parameter->schema->type ?? []), true)) {
            $parameter->style = str_ends_with((string) ($parameter->name ?? ''), '[]') ? 'form' : 'deepObject';
            $parameter->explode = true;
        }
        // Jane sends the documented default of every query parameter the caller leaves out. The
        // API applies its defaults anyway, and API Platform documents `asc` as the default of each
        // `order[…]`: sent together, they would sort by every one of them in turn.
        if (isset($parameter->schema)) {
            unset($parameter->schema->default);
        }
    }
}
