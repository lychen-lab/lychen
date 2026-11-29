<?php

namespace App\Api\Resource\LandAreaSetting\Dto;

use App\Entity\LandAreaSetting;
use Symfony\Component\ObjectMapper\Attribute\Map;

/**
 * Body of PATCH /api/land_area_settings/{uuid} (merge-patch).
 */
#[Map(target: LandAreaSetting::class)]
final class LandAreaSettingPatch
{
    public bool $rotationActivated;
}
