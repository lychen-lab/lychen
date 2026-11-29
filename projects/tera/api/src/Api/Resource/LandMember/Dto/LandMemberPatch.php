<?php

namespace App\Api\Resource\LandMember\Dto;

use App\Entity\LandMember;
use Lychen\Api\Transform\UuidToEntity;
use Lychen\Api\Validator\UuidExists;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\ObjectMapper\Condition\IsNotNull;
use Symfony\Component\Uid\Uuid;

/**
 * Body of PATCH /api/land_members/{uuid} (merge-patch): `landRoles` replaces the member's roles,
 * [] removes them all; absent or null leaves them as they are.
 */
#[Map(target: LandMember::class)]
final class LandMemberPatch
{
    /**
     * @var list<Uuid>|null
     */
    #[UuidExists]
    #[Map(if: new IsNotNull(), transform: UuidToEntity::class)]
    public ?array $landRoles;
}
