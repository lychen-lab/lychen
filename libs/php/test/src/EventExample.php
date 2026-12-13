<?php

namespace Lychen\Test;

use PHPUnit\Framework\Assert;

/**
 * The example body of an event on the bus, from its producer's library in libs/events (see
 * libs/events/README.md): `<domain>/<type>.json`, the domain being the type's first segment.
 *
 * The producer's test holds the payload it records to the example (assertMatches()), and a
 * consumer's test hands the example to its worker (body()): the services share no code, but
 * the tests of both sides read the same format.
 */
final class EventExample
{
    /**
     * Where the API containers see libs/events: the test image copies it there, and every
     * API's dev container mounts it there.
     */
    public const string DIRECTORY = '/events';

    /**
     * The example's body, decoded, with some of its fields replaced. Only fields the example
     * has, each with a value of the example's JSON type (compared as in assertMatches()) or
     * null: a consumer's test cannot put back a field its producer has renamed or removed, nor
     * keep the type of a field its producer has retyped.
     *
     * @param array<string, mixed> $replace
     *
     * @return array<mixed>
     */
    public static function payload(string $type, array $replace = []): array
    {
        $example = self::read($type);

        $unknown = array_diff_key($replace, $example);
        if ([] !== $unknown) {
            throw new \LogicException(\sprintf('The example of %s has no field %s (%s).', $type, implode(', ', array_keys($unknown)), self::path($type)));
        }

        foreach ($replace as $field => $value) {
            $expected = self::shape($example[$field]);
            $given = self::shape($value);
            if (null !== $value && $given !== $expected) {
                throw new \LogicException(\sprintf('The example of %s gives %s as %s, not %s (%s).', $type, $field, self::describe($expected), self::describe($given), self::path($type)));
            }
        }

        return array_replace($example, $replace);
    }

    /**
     * The example's body as JSON, as a consumer receives it, with some of its fields replaced
     * (see payload()).
     *
     * @param array<string, mixed> $replace
     */
    public static function body(string $type, array $replace = []): string
    {
        return json_encode(self::payload($type, $replace), \JSON_THROW_ON_ERROR | \JSON_UNESCAPED_SLASHES | \JSON_UNESCAPED_UNICODE);
    }

    /**
     * Fails unless the payload has the example's fields, no more and no fewer, each of the
     * example's JSON type: string, int, float, bool, null, a list, or an object, whose own
     * fields are compared the same way.
     *
     * @param array<mixed> $payload the payload the producer records, decoded
     */
    public static function assertMatches(string $type, array $payload): void
    {
        Assert::assertSame(
            self::shape(self::read($type)),
            self::shape($payload),
            \sprintf('The payload of %s does not match its example, %s: a change to the format is a change to the example (see libs/events/README.md).', $type, self::path($type)),
        );
    }

    /**
     * @return array<mixed>
     */
    private static function read(string $type): array
    {
        $path = self::path($type);
        if (!is_file($path)) {
            throw new \LogicException(\sprintf('No example of %s at %s: is it in its producer\'s library in libs/events, and does the container see libs/events at %s (the test image copies it, the dev container mounts it; see libs/events/README.md)?', $type, $path, self::DIRECTORY));
        }

        $example = json_decode((string) file_get_contents($path), true, flags: \JSON_THROW_ON_ERROR);
        if (!\is_array($example) || array_is_list($example)) {
            throw new \LogicException(\sprintf('The example of %s must be a JSON object (%s).', $type, $path));
        }

        return $example;
    }

    private static function path(string $type): string
    {
        $domain = strstr($type, '.', true);
        if (false === $domain || '' === $domain) {
            throw new \LogicException(\sprintf('"%s" is no event type: <domain>.<aggregate>.<action>.v<n>.', $type));
        }

        return self::DIRECTORY.'/'.$domain.'/'.$type.'.json';
    }

    /**
     * What assertMatches() compares: the JSON type of a value, or of each field of an object,
     * its fields sorted by name.
     */
    private static function shape(mixed $value): mixed
    {
        if (!\is_array($value)) {
            return get_debug_type($value);
        }

        if (array_is_list($value)) {
            return 'list';
        }

        $shape = array_map(self::shape(...), $value);
        ksort($shape);

        return $shape;
    }

    /**
     * A shape (see shape()) for an error message: the type's name, or an object's shape as JSON.
     */
    private static function describe(mixed $shape): string
    {
        return \is_string($shape) ? $shape : json_encode($shape, \JSON_THROW_ON_ERROR | \JSON_UNESCAPED_SLASHES);
    }
}
