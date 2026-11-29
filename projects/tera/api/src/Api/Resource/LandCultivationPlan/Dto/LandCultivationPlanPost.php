<?php

namespace App\Api\Resource\LandCultivationPlan\Dto;

use App\Entity\LandCultivationPlan;
use App\Security\Interface\LandUuidAwareInterface;
use Lychen\Api\Transform\UuidToEntity;
use Lychen\Api\Validator\UuidExists;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of POST /api/land_cultivation_plans.
 */
#[Map(target: LandCultivationPlan::class)]
final class LandCultivationPlanPost implements LandUuidAwareInterface
{
    #[Assert\NotNull]
    #[UuidExists]
    #[Map(transform: UuidToEntity::class)]
    public Uuid $land;

    #[UuidExists]
    #[Map(transform: UuidToEntity::class)]
    public ?Uuid $landArea = null;

    public ?\DateTime $startDate = null;

    public ?\DateTime $endDate = null;

    public ?\DateTime $expectedSowingDate = null;

    public ?\DateTime $sowingDate = null;

    public ?\DateTime $expectedPlantingDate = null;

    public ?\DateTime $plantingDate = null;

    public ?\DateTime $expectedHarvestingDate = null;

    public ?\DateTime $harvestingDate = null;

    public ?\DateTime $forecastedEndDate = null;

    public function landUuid(): ?Uuid
    {
        return $this->land ?? null;
    }
}
