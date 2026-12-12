<?php

namespace App\Api\Resource\MushroomLog;

use ApiPlatform\Doctrine\Orm\Filter\ExactFilter;
use ApiPlatform\Doctrine\Orm\Filter\PartialSearchFilter;
use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\QueryParameter;
use App\Api\Resource\MushroomLog\Dto\MushroomLogPatch;
use App\Api\Resource\MushroomLog\Dto\MushroomLogPost;
use App\Api\State\MushroomLogProvider;
use App\Entity\Inoculation;
use App\Entity\MushroomLog as MushroomLogEntity;
use App\Workflow\MushroomLog\MushroomLogWorkflow;
use Lychen\Api\State\WorkflowTransitionProcessor;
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
 * The API representation of a MushroomLog entity.
 *
 * A log belongs to the owner of its zone: a person only reaches the logs of their own zones
 * (MushroomLogOwnerExtension), another person's log answers 404. The zone and the wood species
 * are exposed and written by uuid. Its inoculation and that inoculation's strain are exposed by
 * uuid, read-only: POST and DELETE /api/inoculations create and delete the inoculation.
 *
 * The state is read-only: MushroomLogWorkflow moves it. Its exposed transitions are one PATCH
 * each, with no body (/api/mushroom_logs/{uuid}/start_fruiting, /retire), handled by lychen/api's
 * WorkflowTransitionProcessor: 200 with the log, or 409 when its state does not allow it.
 *
 * totalHarvestedGrams and harvestCount are read-only, computed on each read from the log's
 * harvests (MushroomLogProvider, the provider of every operation that reads a log): 0 and 0
 * without harvests.
 */
#[ApiResource(
    stateOptions: new Options(entityClass: MushroomLogEntity::class),
    provider: MushroomLogProvider::class,
    order: ['label' => 'ASC'],
)]
#[Get]
#[GetCollection(
    parameters: [
        // An empty value is not ignored by ExactFilter: without NotBlank it reaches the database.
        'zone' => new QueryParameter(
            filter: new ExactFilter(),
            property: 'zone.uuid',
            constraints: [new Assert\NotBlank(allowNull: true), new Assert\Uuid()],
            description: 'Filter by zone uuid',
        ),
        'woodSpecies' => new QueryParameter(
            filter: new ExactFilter(),
            property: 'woodSpecies.uuid',
            constraints: [new Assert\NotBlank(allowNull: true), new Assert\Uuid()],
            description: 'Filter by wood species uuid',
        ),
        'inoculation.strain' => new QueryParameter(
            filter: new ExactFilter(),
            property: 'inoculation.strain.uuid',
            constraints: [new Assert\NotBlank(allowNull: true), new Assert\Uuid()],
            description: 'Filter by the strain uuid of the inoculation',
        ),
        'inoculation.strain.fungusSpecies' => new QueryParameter(
            filter: new ExactFilter(),
            property: 'inoculation.strain.fungusSpecies.uuid',
            constraints: [new Assert\NotBlank(allowNull: true), new Assert\Uuid()],
            description: 'Filter by the fungus species uuid of the inoculation\'s strain',
        ),
        'state' => new QueryParameter(filter: new ExactFilter(), property: 'state', description: 'Filter by state'),
        'label' => new QueryParameter(filter: new PartialSearchFilter(), property: 'label', description: 'Search in the label'),
    ],
)]
#[Post(input: MushroomLogPost::class, collectDenormalizationErrors: true)]
#[Patch(input: MushroomLogPatch::class, collectDenormalizationErrors: true)]
// A deletion needs no representation: skip mapping the entity to the resource and back.
#[Delete(map: false)]
// map: false hands the entity itself to the processor, which applies the transition and answers
// with this resource mapped from it.
#[Patch(
    uriTemplate: '/mushroom_logs/{uuid}/'.MushroomLogWorkflow::TRANSITION_START_FRUITING,
    options: ['transition' => MushroomLogWorkflow::TRANSITION_START_FRUITING],
    input: false,
    map: false,
    processor: WorkflowTransitionProcessor::class,
)]
#[Patch(
    uriTemplate: '/mushroom_logs/{uuid}/'.MushroomLogWorkflow::TRANSITION_RETIRE,
    options: ['transition' => MushroomLogWorkflow::TRANSITION_RETIRE],
    input: false,
    map: false,
    processor: WorkflowTransitionProcessor::class,
)]
#[Map(source: MushroomLogEntity::class)]
final class MushroomLog
{
    use UuidIdentifierProperty;
    use CreatedAtProperty;
    use UpdatedAtProperty;

    public ?string $label = null;

    // A day (YYYY-MM-DD).
    #[Context([DateTimeNormalizer::FORMAT_KEY => 'Y-m-d'])]
    public ?\DateTimeImmutable $cutAt = null;

    public ?int $diameterCm = null;

    public ?int $lengthCm = null;

    public ?string $notes = null;

    public ?string $state = null;

    /**
     * ManyToOne: the uuid of the log's zone.
     */
    #[Map(source: 'zone', transform: RelationToUuid::class)]
    public ?Uuid $zone = null;

    /**
     * ManyToOne: the uuid of the log's wood species, if known.
     */
    #[Map(source: 'woodSpecies', transform: RelationToUuid::class)]
    public ?Uuid $woodSpecies = null;

    /**
     * OneToOne: the uuid of the log's inoculation, null until it is inoculated. Read-only:
     * POST /api/inoculations creates it.
     */
    #[Map(source: 'inoculation', transform: RelationToUuid::class)]
    public ?Uuid $inoculation = null;

    /**
     * The uuid of the strain of the log's inoculation, null until it is inoculated. Read-only.
     */
    #[Map(source: 'inoculation', transform: [self::class, 'strainOf'])]
    public ?Uuid $strain = null;

    /**
     * The sum of the weights of the log's harvests, in grams. Read-only.
     */
    public int $totalHarvestedGrams = 0;

    /**
     * The number of the log's harvests. Read-only.
     */
    public int $harvestCount = 0;

    public static function strainOf(?Inoculation $inoculation): ?Uuid
    {
        return RelationToUuid::one($inoculation?->getStrain());
    }
}
