<?php

namespace App\Api\Resource\SeedStock;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Api\Resource\SeedStock\Dto\SeedStockPatch;
use App\Api\Resource\SeedStock\Dto\SeedStockPost;
use App\Api\Security\Subject;
use App\Entity\SeedStock as SeedStockEntity;
use Lychen\Api\Trait\CreatedAtProperty;
use Lychen\Api\Trait\UpdatedAtProperty;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Lychen\Api\Transform\RelationToUuid;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;

/**
 * A person's seed stock, to that person alone (SeedStockCustomExtension keeps the collection to
 * their own; no permission gives an API key access to it). It is created for the current
 * person (SeedStockLinkPersonListener).
 */
#[ApiResource(
    stateOptions: new Options(entityClass: SeedStockEntity::class),
)]
#[Get(security: Subject::ENTITY.'.getPerson() === user')]
#[GetCollection]
#[Post(input: SeedStockPost::class, collectDenormalizationErrors: true)]
#[Patch(input: SeedStockPatch::class, collectDenormalizationErrors: true, security: Subject::ENTITY.'.getPerson() === user')]
#[Delete(map: false, security: Subject::ENTITY.'.getPerson() === user')]
#[Map(source: SeedStockEntity::class)]
final class SeedStock
{
    use UuidIdentifierProperty;
    use CreatedAtProperty;
    use UpdatedAtProperty;

    public ?string $name = null;

    /**
     * @var list<Uuid>
     */
    #[Map(source: 'seedStockEntries', transform: RelationToUuid::class)]
    public array $seedStockEntries = [];
}
