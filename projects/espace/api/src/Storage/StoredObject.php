<?php

namespace App\Storage;

/**
 * What the storage holds under a key: its size in bytes and its content type.
 */
final readonly class StoredObject
{
    public function __construct(
        public int $size,
        public ?string $contentType,
    ) {
    }
}
