<?php

namespace App\Api\Resource\LandGreenhouse\Dto;

use App\Entity\LandGreenhouse;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of PATCH /api/land_greenhouses/{uuid} (merge-patch: absent properties are left as they are).
 */
#[Map(target: LandGreenhouse::class)]
final class LandGreenhousePatch
{
    #[Assert\NotBlank(allowNull: true)]
    #[Assert\Length(max: 255)]
    public string $name;

    public ?\DateTime $constructionDate;
}
