<?php

namespace App\Api\Resource\SeedStockEntry;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Api\Resource\SeedStockEntry\Dto\SeedStockEntryPatch;
use App\Api\Resource\SeedStockEntry\Dto\SeedStockEntryPost;
use App\Entity\SeedStockEntry as SeedStockEntryEntity;
use Lychen\Api\Trait\CreatedAtProperty;
use Lychen\Api\Trait\UpdatedAtProperty;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Lychen\Api\Transform\RelationToUuid;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;

/**
 * Seeds entered in a seed stock: bought, or received from a Flora seed library
 * (`receivedFromSeedLot`, see SeedLotGivenHandler).
 *
 * Its operations have no security yet, as before this resource was kept apart from its entity.
 */
#[ApiResource(
    stateOptions: new Options(entityClass: SeedStockEntryEntity::class),
)]
#[Get]
#[GetCollection]
#[Post(input: SeedStockEntryPost::class, collectDenormalizationErrors: true)]
#[Patch(input: SeedStockEntryPatch::class, collectDenormalizationErrors: true)]
#[Delete(map: false)]
#[Map(source: SeedStockEntryEntity::class)]
final class SeedStockEntry
{
    use UuidIdentifierProperty;
    use CreatedAtProperty;
    use UpdatedAtProperty;

    #[Map(source: 'seedStock', transform: RelationToUuid::class)]
    public ?Uuid $seedStock = null;

    public ?string $variety = null;

    public ?int $quantityInGram = null;

    public ?int $quantityInNumberOfSeed = null;

    public ?\DateTimeInterface $purchaseDate = null;

    public ?bool $publiclyShared = null;

    /**
     * The uuid of the Flora seed lot the seeds came from, when a seed library gave them.
     */
    public ?Uuid $receivedFromSeedLot = null;
}
