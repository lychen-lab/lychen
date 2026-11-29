<?php

namespace App\Api\Resource\LandGreenhouseSetting\Dto;

use App\Entity\LandGreenhouseSetting;
use Symfony\Component\ObjectMapper\Attribute\Map;

/**
 * Body of PATCH /api/land_greenhouse_settings/{uuid}: no field can be changed yet.
 */
#[Map(target: LandGreenhouseSetting::class)]
final class LandGreenhouseSettingPatch
{
}
