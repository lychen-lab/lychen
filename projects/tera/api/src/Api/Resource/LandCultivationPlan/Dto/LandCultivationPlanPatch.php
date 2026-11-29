<?php

namespace App\Api\Resource\LandCultivationPlan\Dto;

use App\Entity\LandCultivationPlan;
use Lychen\Api\Transform\UuidToEntity;
use Lychen\Api\Validator\UuidExists;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;

/**
 * Body of PATCH /api/land_cultivation_plans/{uuid} (merge-patch: absent properties are left as
 * they are; `landArea: null` takes the plan out of its area).
 */
#[Map(target: LandCultivationPlan::class)]
final class LandCultivationPlanPatch
{
    #[UuidExists]
    #[Map(transform: UuidToEntity::class)]
    public ?Uuid $landArea;

    public ?\DateTime $startDate;

    public ?\DateTime $endDate;

    public ?\DateTime $expectedSowingDate;

    public ?\DateTime $sowingDate;

    public ?\DateTime $expectedPlantingDate;

    public ?\DateTime $plantingDate;

    public ?\DateTime $expectedHarvestingDate;

    public ?\DateTime $harvestingDate;

    public ?\DateTime $forecastedEndDate;
}
