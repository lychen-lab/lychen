<?php

namespace App\Api\Transform;

use App\Entity\Land;

/**
 * Object mapper transforms exposing what someone who is not a member of a land may know of it
 * (an invitee, a reader of the public proposals), without exposing the land itself.
 */
final class LandSummary
{
    public static function name(?Land $land): ?string
    {
        return $land?->getName();
    }

    public static function surface(?Land $land): ?int
    {
        return $land?->getSurface();
    }

    public static function altitude(?Land $land): ?int
    {
        return $land?->getAltitude();
    }

    public static function city(?Land $land): ?string
    {
        return $land?->getAddress()?->getCity();
    }
}
