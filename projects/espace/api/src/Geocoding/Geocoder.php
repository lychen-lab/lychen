<?php

namespace App\Geocoding;

/**
 * Finds where a postal code (and its city, when given) lies. Tests replace it.
 */
interface Geocoder
{
    /**
     * The coordinates of the place, or null when none is found or the service cannot answer:
     * a listing then goes without, and no distance search finds it.
     */
    public function geocode(string $postalCode, ?string $city): ?Coordinates;
}
