<?php

namespace Lychen\UtilModel\Timestampable\Mapping\Driver;

use Doctrine\DBAL\Types\Types;
use Gedmo\Timestampable\Mapping\Driver\Attribute as GedmoAttribute;

/**
 * Reads #[Gedmo\Timestampable], on the UTC date-time types only: the APIs store no other
 * (docs/conventions/backend.md, Dates). Gedmo finds this class by its name.
 */
final class Attribute extends GedmoAttribute
{
    /** @var string[] */
    protected $validTypes = [
        Types::DATETIME_UTC_MUTABLE,
        Types::DATETIME_UTC_IMMUTABLE,
    ];
}
