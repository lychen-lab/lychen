<?php

namespace App\Entity\Enum;

/**
 * How much sun a space gets.
 */
enum SunExposure: string
{
    case FullSun = 'full_sun';
    case PartialShade = 'partial_shade';
    case Shade = 'shade';

    /**
     * Every value, for the attributes (validation, query parameters).
     */
    public const array VALUES = [
        self::FullSun->value,
        self::PartialShade->value,
        self::Shade->value,
    ];
}
