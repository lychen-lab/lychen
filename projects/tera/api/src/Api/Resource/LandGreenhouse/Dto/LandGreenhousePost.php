<?php

namespace App\Api\Resource\LandGreenhouse\Dto;

use App\Entity\LandGreenhouse;
use App\Security\Interface\LandUuidAwareInterface;
use Lychen\Api\Transform\UuidToEntity;
use Lychen\Api\Validator\UuidExists;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of POST /api/land_greenhouses.
 */
#[Map(target: LandGreenhouse::class)]
final class LandGreenhousePost implements LandUuidAwareInterface
{
    #[Assert\NotNull]
    #[UuidExists]
    #[Map(transform: UuidToEntity::class)]
    public Uuid $land;

    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    public string $name;

    public ?\DateTime $constructionDate = null;

    public function landUuid(): ?Uuid
    {
        return $this->land ?? null;
    }
}
