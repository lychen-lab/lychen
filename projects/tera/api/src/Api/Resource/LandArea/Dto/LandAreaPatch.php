<?php

namespace App\Api\Resource\LandArea\Dto;

use App\Constant\LandAreaKind;
use App\Entity\LandArea;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of PATCH /api/land_areas/{uuid} (merge-patch: absent properties are left as they are).
 */
#[Map(target: LandArea::class)]
final class LandAreaPatch
{
    #[Assert\NotBlank(allowNull: true)]
    #[Assert\Length(max: 255)]
    public string $name;

    public ?string $description;

    #[Assert\Choice(choices: LandAreaKind::ALL)]
    public string $kind;
}
