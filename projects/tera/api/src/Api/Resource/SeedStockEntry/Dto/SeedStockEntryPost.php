<?php

namespace App\Api\Resource\SeedStockEntry\Dto;

use App\Entity\SeedStockEntry;
use Lychen\Api\Transform\UuidToEntity;
use Lychen\Api\Validator\UuidExists;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of POST /api/seed_stock_entries.
 */
#[Map(target: SeedStockEntry::class)]
final class SeedStockEntryPost
{
    #[Assert\NotNull]
    #[UuidExists]
    #[Map(transform: UuidToEntity::class)]
    public Uuid $seedStock;

    #[Assert\Length(max: 255)]
    public ?string $variety = null;

    #[Assert\PositiveOrZero]
    public ?int $quantityInGram = null;

    #[Assert\PositiveOrZero]
    public ?int $quantityInNumberOfSeed = null;

    public ?\DateTime $purchaseDate = null;

    public bool $publiclyShared = false;
}
