<?php

namespace App\Api\Resource\Inoculation;

use ApiPlatform\Doctrine\Orm\Filter\ExactFilter;
use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\QueryParameter;
use App\Api\Resource\Inoculation\Dto\InoculationPatch;
use App\Api\Resource\Inoculation\Dto\InoculationPost;
use App\Api\State\InoculationDeleteProcessor;
use App\Api\State\InoculationPostProcessor;
use App\Entity\Inoculation as InoculationEntity;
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
 * The API representation of an Inoculation entity.
 *
 * An inoculation belongs to the owner of its log's zone: a person only reaches the inoculations
 * of their own logs (MushroomLogChildOwnerExtension), another person's answers 404. The log and the
 * strain are exposed and written by uuid; the log cannot be changed once the inoculation is
 * created. Creating one moves its log from prepared to incubating, deleting it moves the log
 * back (InoculationPostProcessor, InoculationDeleteProcessor): 422 when the log's state does
 * not allow it.
 */
#[ApiResource(
    stateOptions: new Options(entityClass: InoculationEntity::class),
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
    ],
)]
#[Post(input: InoculationPost::class, collectDenormalizationErrors: true, processor: InoculationPostProcessor::class)]
#[Patch(input: InoculationPatch::class, collectDenormalizationErrors: true)]
// A deletion needs no representation: skip mapping the entity to the resource and back.
#[Delete(map: false, processor: InoculationDeleteProcessor::class)]
#[Map(source: InoculationEntity::class)]
final class Inoculation
{
    use UuidIdentifierProperty;
    use CreatedAtProperty;
    use UpdatedAtProperty;

    /**
     * OneToOne: the uuid of the inoculated mushroom log.
     */
    #[Map(source: 'mushroomLog', transform: RelationToUuid::class)]
    public ?Uuid $mushroomLog = null;

    /**
     * ManyToOne: the uuid of the strain.
     */
    #[Map(source: 'strain', transform: RelationToUuid::class)]
    public ?Uuid $strain = null;

    // A day (YYYY-MM-DD).
    #[Context([DateTimeNormalizer::FORMAT_KEY => 'Y-m-d'])]
    public ?\DateTimeImmutable $inoculatedAt = null;

    public ?string $method = null;

    public ?int $quantity = null;

    public ?string $notes = null;
}
