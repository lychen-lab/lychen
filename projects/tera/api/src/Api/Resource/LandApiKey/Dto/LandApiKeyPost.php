<?php

namespace App\Api\Resource\LandApiKey\Dto;

use ApiPlatform\Metadata\ApiProperty;
use App\Entity\LandApiKey;
use App\Security\Constant\LandMemberPermission;
use App\Security\Interface\LandUuidAwareInterface;
use Lychen\Api\Transform\UuidToEntity;
use Lychen\Api\Validator\UuidExists;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of POST /api/land_api_keys.
 */
#[Map(target: LandApiKey::class)]
final class LandApiKeyPost implements LandUuidAwareInterface
{
    #[Assert\NotNull]
    #[UuidExists]
    #[Map(transform: UuidToEntity::class)]
    public Uuid $land;

    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    public string $name;

    /**
     * @var list<string>
     */
    #[Assert\Choice(choices: LandMemberPermission::ALL, multiple: true)]
    #[ApiProperty(schema: ['type' => 'array', 'items' => ['type' => 'string', 'enum' => LandMemberPermission::ALL]])]
    public array $permissions = [];

    public function landUuid(): ?Uuid
    {
        return $this->land ?? null;
    }
}
