<?php

namespace App\Api\Resource\LandMemberInvitation\Dto;

use App\Entity\LandMemberInvitation;
use Lychen\Api\Transform\UuidToEntity;
use Lychen\Api\Validator\UuidExists;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\ObjectMapper\Condition\IsNotNull;
use Symfony\Component\Uid\Uuid;

/**
 * Body of PATCH /api/land_member_invitations/{uuid} (merge-patch): `landRoles` replaces the
 * roles the invitee will get, [] removes them all; absent or null leaves them as they are.
 */
#[Map(target: LandMemberInvitation::class)]
final class LandMemberInvitationPatch
{
    /**
     * @var list<Uuid>|null
     */
    #[UuidExists]
    #[Map(if: new IsNotNull(), transform: UuidToEntity::class)]
    public ?array $landRoles;
}
