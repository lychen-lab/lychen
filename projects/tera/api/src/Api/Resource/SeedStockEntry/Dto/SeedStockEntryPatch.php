<?php

namespace App\Api\Resource\SeedStockEntry\Dto;

use App\Entity\SeedStockEntry;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of PATCH /api/seed_stock_entries/{uuid} (merge-patch: absent properties are left as they are).
 */
#[Map(target: SeedStockEntry::class)]
final class SeedStockEntryPatch
{
    #[Assert\Length(max: 255)]
    public ?string $variety;

    #[Assert\PositiveOrZero]
    public ?int $quantityInGram;

    #[Assert\PositiveOrZero]
    public ?int $quantityInNumberOfSeed;

    public ?\DateTime $purchaseDate;

    public bool $publiclyShared;
}
