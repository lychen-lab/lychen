<?php

namespace App\Api\Resource\LandMemberSetting\Dto;

use App\Entity\LandMemberSetting;
use Symfony\Component\ObjectMapper\Attribute\Map;

/**
 * Body of PATCH /api/land_member_settings/{uuid} (merge-patch).
 */
#[Map(target: LandMemberSetting::class)]
final class LandMemberSettingPatch
{
    public bool $emailNotificationActivated;
}
