<?php

namespace App\Api\Resource\SeedStock\Dto;

use App\Entity\SeedStock;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of POST /api/seed_stocks: a stock of the current person.
 */
#[Map(target: SeedStock::class)]
final class SeedStockPost
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    public string $name;
}
