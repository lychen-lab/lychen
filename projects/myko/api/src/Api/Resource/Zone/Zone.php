<?php

namespace App\Api\Resource\Zone;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Api\Resource\Zone\Dto\ZonePatch;
use App\Api\Resource\Zone\Dto\ZonePost;
use App\Api\State\ZoneDeleteProcessor;
use App\Entity\Zone as ZoneEntity;
use Lychen\Api\Trait\CreatedAtProperty;
use Lychen\Api\Trait\UpdatedAtProperty;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Symfony\Component\ObjectMapper\Attribute\Map;

/**
 * The API representation of a Zone entity.
 *
 * A person only reaches their own zones (ZoneOwnerExtension): another person's answers
 * 404. The owner is the person who creates the zone (ZoneLinkOwnerListener), never part
 * of an input. A zone that still holds mushroom logs cannot be deleted (ZoneDeleteProcessor).
 */
#[ApiResource(
    stateOptions: new Options(entityClass: ZoneEntity::class),
)]
#[Get]
#[GetCollection]
#[Post(input: ZonePost::class, collectDenormalizationErrors: true)]
#[Patch(input: ZonePatch::class, collectDenormalizationErrors: true)]
// A deletion needs no representation: skip mapping the entity to the resource and back.
#[Delete(map: false, processor: ZoneDeleteProcessor::class)]
#[Map(source: ZoneEntity::class)]
final class Zone
{
    use UuidIdentifierProperty;
    use CreatedAtProperty;
    use UpdatedAtProperty;

    public ?string $name = null;

    public ?string $description = null;
}
