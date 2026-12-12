<?php

namespace App\Api\Resource\Strain;

use ApiPlatform\Doctrine\Orm\Filter\ExactFilter;
use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\QueryParameter;
use App\Api\Resource\Strain\Dto\StrainPatch;
use App\Api\Resource\Strain\Dto\StrainPost;
use App\Api\State\StrainDeleteProcessor;
use App\Entity\Strain as StrainEntity;
use Lychen\Api\Trait\CreatedAtProperty;
use Lychen\Api\Trait\UpdatedAtProperty;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Lychen\Api\Transform\RelationToUuid;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * The API representation of a Strain entity.
 *
 * A person only reaches their own strains (StrainOwnerExtension): another person's answers
 * 404. The owner is the person who creates the strain (StrainLinkOwnerListener), never part
 * of an input. The fungus species is exposed and written by uuid, as Flora's relations. A strain
 * that an inoculation uses cannot be deleted (StrainDeleteProcessor).
 */
#[ApiResource(
    stateOptions: new Options(entityClass: StrainEntity::class),
    // Names are not unique: the uuid keeps the order stable from one page to the next.
    order: ['name' => 'ASC', 'uuid' => 'ASC'],
)]
#[Get]
#[GetCollection(
    parameters: [
        'fungusSpecies' => new QueryParameter(
            filter: new ExactFilter(),
            property: 'fungusSpecies.uuid',
            // An empty value is not ignored by ExactFilter: without NotBlank it reaches the database.
            constraints: [new Assert\NotBlank(allowNull: true), new Assert\Uuid()],
            description: 'Filter by fungus species uuid',
        ),
    ],
)]
#[Post(input: StrainPost::class, collectDenormalizationErrors: true)]
#[Patch(input: StrainPatch::class, collectDenormalizationErrors: true)]
// A deletion needs no representation: skip mapping the entity to the resource and back.
#[Delete(map: false, processor: StrainDeleteProcessor::class)]
#[Map(source: StrainEntity::class)]
final class Strain
{
    use UuidIdentifierProperty;
    use CreatedAtProperty;
    use UpdatedAtProperty;

    public ?string $name = null;

    public ?string $supplier = null;

    public ?string $notes = null;

    /**
     * ManyToOne: the uuid of the strain's fungus species.
     */
    #[Map(source: 'fungusSpecies', transform: RelationToUuid::class)]
    public ?Uuid $fungusSpecies = null;
}
