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

    /**
     * @var array<string, string>
     */
    private static array $contents = [];

    public static function reset(): void
    {
        self::$objects = [];
        self::$contents = [];
    }

    /**
     * What the browser would PUT to the upload URL: an image of that size, with the metadata of a
     * camera, unless $content says otherwise.
     */
    public static function upload(string $key, int $size, string $contentType, ?string $content = null): void
    {
        self::$objects[$key] = new StoredObject($size, $contentType);
        self::$contents[$key] = $content ?? TestImage::of($contentType, $size);
    }

    public static function content(string $key): ?string
    {
        return self::$contents[$key] ?? null;
    }

    /**
     * @return list<string>
     */
    public static function keys(): array
    {
        return array_keys(self::$objects);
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

    public function read(string $key, int $maxSize): ?string
    {
        $content = self::content($key);

        return null === $content ? null : substr($content, 0, $maxSize);
    }

    public function write(string $key, string $content, string $contentType): void
    {
        self::$objects[$key] = new StoredObject(\strlen($content), $contentType);
        self::$contents[$key] = $content;
    }

    public function delete(string $key): void
    {
        unset(self::$objects[$key], self::$contents[$key]);
    }

    public function createBucket(): bool
    {
        return false;
    }
}
