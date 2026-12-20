<?php

namespace App\Tests\Utils;

use App\Geocoding\Coordinates;
use App\Geocoding\Geocoder;

/**
 * The geocoder of the tests: the town halls of a few postal codes, none for the others.
 */
final class StubGeocoder implements Geocoder
{
    public const array KNOWN = [
        '69001' => [45.767634, 4.834312],   // Lyon
        '69100' => [45.771944, 4.880278],   // Villeurbanne, 4 km away
        '59000' => [50.636565, 3.063528],   // Lille
    ];

    public function geocode(string $postalCode, ?string $city): ?Coordinates
    {
        $point = self::KNOWN[$postalCode] ?? null;

        return null === $point ? null : new Coordinates($point[0], $point[1]);
    }
}
