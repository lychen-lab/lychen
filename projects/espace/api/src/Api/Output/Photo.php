<?php

namespace App\Api\Output;

/**
 * A ready photo, as a listing shows it: its uuid, and a URL that shows it for an hour at least.
 */
final class Photo
{
    public function __construct(
        public string $uuid,
        public string $url,
    ) {
    }
}
