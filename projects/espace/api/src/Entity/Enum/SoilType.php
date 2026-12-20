<?php

namespace App\Entity\Enum;

/**
 * The soil of a space, as a gardener names it.
 */
enum SoilType: string
{
    case Clay = 'clay';
    case Sandy = 'sandy';
    case Loamy = 'loamy';
    case Chalky = 'chalky';
    case Stony = 'stony';
    case Humus = 'humus';

    /**
     * Every value, for the attributes (validation, query parameters).
     */
    public const array VALUES = [
        self::Clay->value,
        self::Sandy->value,
        self::Loamy->value,
        self::Chalky->value,
        self::Stony->value,
        self::Humus->value,
    ];
}
