<?php

namespace App\Entity\Enum;

/**
 * What kind of space a listing is about: the site promises gardens, fields, cellars and other places.
 */
enum AreaType: string
{
    case Garden = 'garden';
    case Field = 'field';
    case Orchard = 'orchard';
    case Cellar = 'cellar';
    case Greenhouse = 'greenhouse';
    case Rooftop = 'rooftop';
    case Other = 'other';

    /**
     * Every value, for the attributes (validation, query parameters).
     */
    public const array VALUES = [
        self::Garden->value,
        self::Field->value,
        self::Orchard->value,
        self::Cellar->value,
        self::Greenhouse->value,
        self::Rooftop->value,
        self::Other->value,
    ];
}
