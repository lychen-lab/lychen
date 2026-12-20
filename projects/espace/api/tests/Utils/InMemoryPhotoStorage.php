<?php

namespace App\Tests\Utils;

use App\Storage\PhotoStorage;
use App\Storage\StoredObject;

/**
 * The photos' bucket of the tests: an array, static so that it outlives the kernel the browser
 * reboots between requests. A test "uploads" with upload(), and resets it with reset().
 */
final class InMemoryPhotoStorage implements PhotoStorage
{
    /**
     * @var array<string, StoredObject>
     */
    private static array $objects = [];

    public static function reset(): void
    {
        self::$objects = [];
    }

    /**
     * What the browser would PUT to the upload URL.
     */
    public static function upload(string $key, int $size, string $contentType): void
    {
        self::$objects[$key] = new StoredObject($size, $contentType);
    }

    public static function has(string $key): bool
    {
        return isset(self::$objects[$key]);
    }

    public function presignUpload(string $key, \DateTimeImmutable $expires): string
    {
        return \sprintf('https://storage.test/%s?method=PUT&expires=%d', $key, $expires->getTimestamp());
    }

    public function presignDownload(string $key, \DateTimeImmutable $expires): string
    {
        return \sprintf('https://storage.test/%s?expires=%d', $key, $expires->getTimestamp());
    }

    public function head(string $key): ?StoredObject
    {
        return self::$objects[$key] ?? null;
    }

    public function delete(string $key): void
    {
        unset(self::$objects[$key]);
    }

    public function createBucket(): bool
    {
        return false;
    }
}
