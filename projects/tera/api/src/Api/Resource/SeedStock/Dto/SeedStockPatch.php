<?php

namespace App\Api\Resource\SeedStock\Dto;

use App\Entity\SeedStock;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of PATCH /api/seed_stocks/{uuid} (merge-patch: absent properties are left as they are).
 */
#[Map(target: SeedStock::class)]
final class SeedStockPatch
{
    #[Assert\NotBlank(allowNull: true)]
    #[Assert\Length(max: 255)]
    public string $name;
}
