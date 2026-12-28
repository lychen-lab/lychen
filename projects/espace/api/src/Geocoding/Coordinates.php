<?php

namespace App\Geocoding;

/**
 * A point on Earth, in decimal degrees (WGS 84).
 */
final readonly class Coordinates
{
    /**
     * `lat,lng` in decimal degrees, each within its bounds: -90 to 90, -180 to 180.
     */
    public const string PATTERN = '/^\s*(-?(?:90(?:\.0+)?|[1-8]?\d(?:\.\d+)?))\s*,\s*(-?(?:180(?:\.0+)?|(?:1[0-7]\d|[1-9]?\d)(?:\.\d+)?))\s*$/';

    public function __construct(
        public float $latitude,
        public float $longitude,
    ) {
    }

    /**
     * `lat,lng` as a query writes it (`45.76,4.83`), null for anything else (PATTERN).
     */
    public static function fromString(mixed $value): ?self
    {
        if (!\is_string($value) || 1 !== preg_match(self::PATTERN, $value, $matches)) {
            return null;
        }

        return new self((float) $matches[1], (float) $matches[2]);
    }
}
