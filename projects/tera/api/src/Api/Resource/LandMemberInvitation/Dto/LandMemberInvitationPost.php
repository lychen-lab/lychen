<?php

namespace App\Api\Resource\LandMemberInvitation\Dto;

use App\Entity\LandMemberInvitation;
use App\Security\Interface\LandUuidAwareInterface;
use Lychen\Api\Transform\UuidToEntity;
use Lychen\Api\Validator\UuidExists;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of POST /api/land_member_invitations.
 */
#[Map(target: LandMemberInvitation::class)]
final class LandMemberInvitationPost implements LandUuidAwareInterface
{
    #[Assert\NotNull]
    #[UuidExists]
    #[Map(transform: UuidToEntity::class)]
    public Uuid $land;

    #[Assert\NotBlank]
    #[Assert\Email]
    #[Assert\Length(max: 255)]
    public string $email;

    /**
     * @var list<Uuid>
     */
    #[UuidExists]
    #[Map(transform: UuidToEntity::class)]
    public array $landRoles = [];

    public function landUuid(): ?Uuid
    {
        return $this->land ?? null;
    }
}
