<?php

namespace App\Api\Resource\LandSetting\Dto;

use App\Entity\LandSetting;
use Symfony\Component\ObjectMapper\Attribute\Map;

/**
 * Body of PATCH /api/land_settings/{uuid} (merge-patch: absent properties are left as they are).
 */
#[Map(target: LandSetting::class)]
final class LandSettingPatch
{
    public bool $lookingForMember;
}
