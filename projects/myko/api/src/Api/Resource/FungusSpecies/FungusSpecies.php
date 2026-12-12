<?php

namespace App\Api\Resource\FungusSpecies;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Entity\FungusSpecies as FungusSpeciesEntity;
use Lychen\Api\Trait\CodeProperty;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Symfony\Component\ObjectMapper\Attribute\Map;

/**
 * The API representation of a FungusSpecies entity: reference data, read-only.
 */
#[ApiResource(
    stateOptions: new Options(entityClass: FungusSpeciesEntity::class),
)]
#[Get]
#[GetCollection]
#[Map(source: FungusSpeciesEntity::class)]
final class FungusSpecies
{
    use UuidIdentifierProperty;
    use CodeProperty;

    public ?string $scientificName = null;
}
