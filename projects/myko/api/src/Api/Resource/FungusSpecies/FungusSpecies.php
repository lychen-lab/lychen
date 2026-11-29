<?php

namespace App\Api\Resource\FungusSpecies;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Entity\FungusSpecies as FungusSpeciesEntity;
use Lychen\Api\Trait\CodeTrait;
use Lychen\Api\Trait\UuidIdentifierTrait;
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
    use UuidIdentifierTrait;
    use CodeTrait;

    public ?string $scientificName = null;
}
