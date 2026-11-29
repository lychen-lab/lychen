<?php

namespace App\Api\Resource\WoodSpecies;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Entity\WoodSpecies as WoodSpeciesEntity;
use Lychen\Api\Trait\CodeTrait;
use Lychen\Api\Trait\UuidIdentifierTrait;
use Symfony\Component\ObjectMapper\Attribute\Map;

/**
 * The API representation of a WoodSpecies entity: reference data, read-only.
 */
#[ApiResource(
    stateOptions: new Options(entityClass: WoodSpeciesEntity::class),
)]
#[Get]
#[GetCollection]
#[Map(source: WoodSpeciesEntity::class)]
final class WoodSpecies
{
    use UuidIdentifierTrait;
    use CodeTrait;

    public ?string $scientificName = null;
}
