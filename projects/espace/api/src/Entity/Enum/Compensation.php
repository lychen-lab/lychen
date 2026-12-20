<?php

namespace App\Entity\Enum;

/**
 * What the owner of a space expects in return.
 */
enum Compensation: string
{
    case Free = 'free';
    case HarvestSharing = 'harvest_sharing';
    case Maintenance = 'maintenance';

    /**
     * Every value, for the attributes (validation, query parameters).
     */
    public const array VALUES = [
        self::Free->value,
        self::HarvestSharing->value,
        self::Maintenance->value,
    ];
}
