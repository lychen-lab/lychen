<?php

namespace App\Api\Resource\LandRole\Dto;

use ApiPlatform\Metadata\ApiProperty;
use App\Entity\LandRole;
use App\Security\Constant\LandMemberPermission;
use App\Security\Interface\LandUuidAwareInterface;
use Lychen\Api\Transform\UuidToEntity;
use Lychen\Api\Validator\UuidExists;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of POST /api/land_roles.
 */
#[Map(target: LandRole::class)]
final class LandRolePost implements LandUuidAwareInterface
{
    #[Assert\NotNull]
    #[UuidExists]
    #[Map(transform: UuidToEntity::class)]
    public Uuid $land;

    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    public string $name;

    /**
     * @var list<string>|null
     */
    #[Assert\Choice(choices: LandMemberPermission::ALL, multiple: true)]
    #[ApiProperty(schema: ['type' => 'array', 'items' => ['type' => 'string', 'enum' => LandMemberPermission::ALL]])]
    public ?array $permissions = null;

    public function landUuid(): ?Uuid
    {
        return $this->land ?? null;
    }
}
