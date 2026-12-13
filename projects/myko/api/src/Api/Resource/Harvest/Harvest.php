<?php

namespace App\Api\Resource\Harvest;

use ApiPlatform\Doctrine\Orm\Filter\DateFilter;
use ApiPlatform\Doctrine\Orm\Filter\ExactFilter;
use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\QueryParameter;
use App\Api\Resource\Harvest\Dto\HarvestPatch;
use App\Api\Resource\Harvest\Dto\HarvestPost;
use App\Api\State\HarvestPostProcessor;
use App\Entity\Harvest as HarvestEntity;
use Lychen\Api\Trait\CreatedAtProperty;
use Lychen\Api\Trait\UpdatedAtProperty;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Lychen\Api\Transform\RelationToUuid;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Serializer\Attribute\Context;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * The API representation of a Harvest entity.
 *
 * A harvest belongs to the owner of its log's zone: a person only reaches the harvests of their
 * own logs (MushroomLogChildOwnerExtension), another person's answers 404. The log is exposed and
 * written by uuid, and cannot be changed once the harvest is created. Creating one is refused
 * (422) on a prepared or retired log, and moves an incubating log to fruiting
 * (HarvestPostProcessor); a harvest can be edited and deleted whatever the log's state.
 */
#[ApiResource(
    stateOptions: new Options(entityClass: HarvestEntity::class),
    // Two harvests of the same day come the latest created first.
    order: ['harvestedAt' => 'DESC', 'id' => 'DESC'],
)]
#[Get]
#[GetCollection(
    parameters: [
        // An empty value is not ignored by ExactFilter: without NotBlank it reaches the database.
        'mushroomLog' => new QueryParameter(
            filter: new ExactFilter(),
            property: 'mushroomLog.uuid',
            constraints: [new Assert\NotBlank(allowNull: true), new Assert\Uuid()],
            description: 'Filter by mushroom log uuid',
        ),
        // harvestedAt[after] and harvestedAt[before], both inclusive.
        'harvestedAt' => new QueryParameter(filter: new DateFilter(), property: 'harvestedAt', description: 'Filter by harvest day'),
    ],
)]
#[Post(input: HarvestPost::class, collectDenormalizationErrors: true, processor: HarvestPostProcessor::class)]
#[Patch(input: HarvestPatch::class, collectDenormalizationErrors: true)]
// A deletion needs no representation: skip mapping the entity to the resource and back.
#[Delete(map: false)]
#[Map(source: HarvestEntity::class)]
final class Harvest
{
    use UuidIdentifierProperty;
    use CreatedAtProperty;
    use UpdatedAtProperty;

    /**
     * ManyToOne: the uuid of the harvested mushroom log.
     */
    #[Map(source: 'mushroomLog', transform: RelationToUuid::class)]
    public ?Uuid $mushroomLog = null;

    // A day (YYYY-MM-DD).
    #[Context([DateTimeNormalizer::FORMAT_KEY => 'Y-m-d'])]
    public ?\DateTimeImmutable $harvestedAt = null;

    public ?int $weightGrams = null;

    public ?string $notes = null;
}
