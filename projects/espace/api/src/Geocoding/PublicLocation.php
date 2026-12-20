<?php

namespace App\Geocoding;

/**
 * Where the API says a listing lies: its coordinates rounded to PRECISION decimals, about a
 * kilometre. The precise ones stay in the database; every distance the API computes or filters
 * on starts from these (PUBLIC_DISTANCE_KM), so that no search, however narrow, gives them away.
 */
final class PublicLocation
{
    public const int PRECISION = 2;

    private const float EARTH_RADIUS_KM = 6371.0;

    public static function round(?float $coordinate): ?float
    {
        return null === $coordinate ? null : round($coordinate, self::PRECISION);
    }

    /**
     * The great-circle (haversine) distance in km from a listing's public position to a point,
     * to the hundred metres. Null when the listing has no coordinates.
     */
    public static function distanceKm(?float $latitude, ?float $longitude, Coordinates $point): ?float
    {
        $from = null === $latitude || null === $longitude
            ? null
            : new Coordinates((float) self::round($latitude), (float) self::round($longitude));
        if (null === $from) {
            return null;
        }

        $haversine = sin(deg2rad($point->latitude - $from->latitude) / 2) ** 2
            + cos(deg2rad($from->latitude)) * cos(deg2rad($point->latitude)) * sin(deg2rad($point->longitude - $from->longitude) / 2) ** 2;

        return round(self::EARTH_RADIUS_KM * 2 * asin(min(1.0, sqrt($haversine))), 1);
    }
}
