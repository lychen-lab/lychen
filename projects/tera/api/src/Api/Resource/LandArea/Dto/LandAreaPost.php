<?php

namespace App\Api\Resource\LandArea\Dto;

use App\Constant\LandAreaKind;
use App\Entity\LandArea;
use App\Security\Interface\LandUuidAwareInterface;
use Lychen\Api\Transform\UuidToEntity;
use Lychen\Api\Validator\UuidExists;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of POST /api/land_areas.
 */
#[Map(target: LandArea::class)]
final class LandAreaPost implements LandUuidAwareInterface
{
    #[Assert\NotNull]
    #[UuidExists]
    #[Map(transform: UuidToEntity::class)]
    public Uuid $land;

    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    public string $name;

    public ?string $description = null;

    #[Assert\Choice(choices: LandAreaKind::ALL)]
    public string $kind = LandAreaKind::OPEN_SOIL;

    public function landUuid(): ?Uuid
    {
        return $this->land ?? null;
    }
}
