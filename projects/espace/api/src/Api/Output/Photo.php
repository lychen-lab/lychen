<?php

namespace App\Api\Output;

/**
 * A ready photo, as a listing shows it: its id, and a URL that shows it for an hour.
 */
final class Photo
{
    public function __construct(
        public string $id,
        public string $url,
    ) {
    }
}
