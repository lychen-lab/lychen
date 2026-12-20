<?php

namespace App\Api\Resource\AreaRequest;

use ApiPlatform\Doctrine\Orm\Filter\ExactFilter;
use ApiPlatform\Doctrine\Orm\Filter\PartialSearchFilter;
use ApiPlatform\Doctrine\Orm\Filter\SortFilter;
use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\QueryParameter;
use ApiPlatform\OpenApi\Model\Operation as OpenApiOperation;
use App\Api\Resource\AreaRequest\Dto\AreaRequestPatch;
use App\Api\Resource\AreaRequest\Dto\AreaRequestPost;
use App\Api\Resource\AreaRequest\Dto\AreaRequestReject;
use App\Api\State\DraftContentProcessor;
use App\Api\State\GeolocateProcessor;
use App\Api\Trait\ActivitiesAsStringTrait;
use App\Api\Trait\PlaceTrait;
use App\Api\Trait\UninitializedUuidIdentifierProperty;
use App\Api\Transform\DistanceFromSearchPoint;
use App\Api\Transform\PersonName;
use App\Doctrine\Filter\MineFilter;
use App\Doctrine\Filter\NearFilter;
use App\Entity\AreaRequest as AreaRequestEntity;
use App\Geocoding\Coordinates;
use App\Geocoding\PublicLocation;
use App\Workflow\AreaRequest\AreaRequestWorkflow;
use Lychen\Api\Output\Counts;
use Lychen\Api\Output\WorkflowDiagram;
use Lychen\Api\State\CountByProvider;
use Lychen\Api\State\WorkflowDiagramProvider;
use Lychen\Api\State\WorkflowTransitionProcessor;
use Lychen\Api\Trait\CreatedAtProperty;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Serializer\Attribute\Context;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Keep this the only class mapped from the AreaRequest entity: Symfony registers a
 * single reverse mapping per source class, so property-level #[Map] attributes of a
 * second DTO would be ignored. Visibility is enforced by AreaVisibilityExtension.
 */
#[ApiResource(
    stateOptions: new Options(entityClass: AreaRequestEntity::class),
)]
#[Get]
// Keep it after the plain Get, which IRIs are generated from.
#[Get(
    uriTemplate: '/area_requests/{uuid}/workflow_mermaid',
    openapi: new OpenApiOperation(summary: 'Retrieves the Mermaid diagram of the AreaRequest workflow, current place outlined.'),
    output: WorkflowDiagram::class,
    provider: WorkflowDiagramProvider::class,
    map: false,
)]
// The subtotals of the collection, by place: its filters but `place` (every place is
// counted, for the tabs of a list) and the sort. Keep them in step with the GetCollection's.
#[Get(
    uriTemplate: '/area_requests/place_counts',
    routePriority: 1,
    openapi: new OpenApiOperation(summary: 'Counts the AreaRequests the user may see by workflow place, under the filters of the collection.'),
    options: ['countBy' => 'place'],
    parameters: [
        'mine' => new QueryParameter(
            schema: ['type' => 'boolean'],
            filter: MineFilter::class,
            property: 'requester',
            description: 'true: only the current user\'s own, whatever their place; false: all but theirs',
        ),
        'activity' => new QueryParameter(
            filter: new ExactFilter(),
            property: 'activities.code',
            description: 'Filter by activity code',
        ),
        'city' => new QueryParameter(
            filter: new PartialSearchFilter(),
            property: 'city',
            description: 'Filter by city (partial, case-insensitive)',
        ),
        'near' => new QueryParameter(
            schema: ['type' => 'string', 'example' => '45.76,4.83'],
            filter: NearFilter::class,
            constraints: [new Assert\Regex(pattern: Coordinates::PATTERN, message: 'Write the point latitude,longitude, in decimal degrees.')],
            description: 'latitude,longitude: only the listings within radius km of this point, each with its distance',
        ),
        'radius' => new QueryParameter(
            schema: ['type' => 'integer', 'minimum' => 1, 'maximum' => 200, 'default' => NearFilter::DEFAULT_RADIUS_KM],
            constraints: [new Assert\Range(min: 1, max: 200)],
            description: 'The radius of near, in km',
        ),
    ],
    output: Counts::class,
    map: false,
    provider: CountByProvider::class,
)]
#[GetCollection(
    parameters: [
        'place' => new QueryParameter(
            schema: ['type' => 'string', 'enum' => AreaRequestWorkflow::PLACES],
            filter: new ExactFilter(),
            property: 'place',
            description: 'Filter by workflow place',
        ),
        'mine' => new QueryParameter(
            schema: ['type' => 'boolean'],
            filter: MineFilter::class,
            property: 'requester',
            description: 'true: only the current user\'s own, whatever their place; false: all but theirs',
        ),
        'activity' => new QueryParameter(
            filter: new ExactFilter(),
            property: 'activities.code',
            description: 'Filter by activity code',
        ),
        'city' => new QueryParameter(
            filter: new PartialSearchFilter(),
            property: 'city',
            description: 'Filter by city (partial, case-insensitive)',
        ),
        'near' => new QueryParameter(
            schema: ['type' => 'string', 'example' => '45.76,4.83'],
            filter: NearFilter::class,
            constraints: [new Assert\Regex(pattern: Coordinates::PATTERN, message: 'Write the point latitude,longitude, in decimal degrees.')],
            description: 'latitude,longitude: only the listings within radius km of this point, each with its distance',
        ),
        'radius' => new QueryParameter(
            schema: ['type' => 'integer', 'minimum' => 1, 'maximum' => 200, 'default' => NearFilter::DEFAULT_RADIUS_KM],
            constraints: [new Assert\Range(min: 1, max: 200)],
            description: 'The radius of near, in km',
        ),
        'order[createdAt]' => new QueryParameter(
            filter: new SortFilter(),
            property: 'createdAt',
        ),
    ],
)]
// Geocoded from the postal code and city before it is persisted.
#[Post(input: AreaRequestPost::class, collectDenormalizationErrors: true, processor: GeolocateProcessor::class)]
// Only a draft can be edited (409 otherwise).
#[Patch(input: AreaRequestPatch::class, collectDenormalizationErrors: true, processor: DraftContentProcessor::class)]
// One PATCH per workflow transition. map: false hands the entity itself to the processor,
// which applies the transition and answers with this resource mapped from it (409 when
// the current place does not allow it). Who reaches which transition is decided by
// AreaVisibilityExtension: the owner submits and archives, moderators decide.
#[Patch(
    uriTemplate: '/area_requests/{uuid}/'.AreaRequestWorkflow::TRANSITION_SUBMIT,
    openapi: new OpenApiOperation(summary: 'Submits the draft AreaRequest to moderation (owner only).'),
    options: ['transition' => AreaRequestWorkflow::TRANSITION_SUBMIT],
    input: false,
    map: false,
    processor: WorkflowTransitionProcessor::class,
)]
#[Patch(
    uriTemplate: '/area_requests/{uuid}/'.AreaRequestWorkflow::TRANSITION_APPROVE,
    openapi: new OpenApiOperation(summary: 'Activates the AreaRequest waiting for validation (moderators only).'),
    options: ['transition' => AreaRequestWorkflow::TRANSITION_APPROVE],
    input: false,
    map: false,
    processor: WorkflowTransitionProcessor::class,
)]
#[Patch(
    uriTemplate: '/area_requests/{uuid}/'.AreaRequestWorkflow::TRANSITION_REJECT,
    openapi: new OpenApiOperation(summary: 'Sends the AreaRequest back to its owner as a draft, with the reason (moderators only).'),
    options: ['transition' => AreaRequestWorkflow::TRANSITION_REJECT],
    input: AreaRequestReject::class,
    map: false,
    processor: WorkflowTransitionProcessor::class,
)]
#[Patch(
    uriTemplate: '/area_requests/{uuid}/'.AreaRequestWorkflow::TRANSITION_ARCHIVE,
    openapi: new OpenApiOperation(summary: 'Archives the AreaRequest (owner only).'),
    options: ['transition' => AreaRequestWorkflow::TRANSITION_ARCHIVE],
    input: false,
    map: false,
    processor: WorkflowTransitionProcessor::class,
)]
// A deletion needs no representation: skip mapping the entity to the resource and back.
#[Delete(map: false)]
#[Map(source: AreaRequestEntity::class)]
final class AreaRequest
{
    use UninitializedUuidIdentifierProperty;
    use CreatedAtProperty;
    use PlaceTrait;
    use ActivitiesAsStringTrait;

    public ?string $title = null;
    public ?string $description = null;
    public ?\DateTimeImmutable $archivedAt = null;

    /**
     * Why moderation sent the listing back. Only ever set on a draft, which nobody but
     * its owner can read (AreaVisibilityExtension), and cleared when it is submitted again.
     */
    public ?string $rejectionReason = null;
    public ?int $minimalSurfaceRequested = null;
    public ?string $city = null;
    public ?string $postalCode = null;

    /**
     * Rounded to about a kilometre (PublicLocation): never the precise coordinates.
     */
    #[Map(transform: [PublicLocation::class, 'round'])]
    public ?float $latitude = null;

    #[Map(transform: [PublicLocation::class, 'round'])]
    public ?float $longitude = null;

    /**
     * In km, from the point of `?near=`: null without one.
     */
    #[Map(source: 'latitude', transform: DistanceFromSearchPoint::class)]
    public ?float $distance = null;

    #[ApiProperty(schema: ['type' => ['string', 'null'], 'format' => 'date'])]
    #[Context(normalizationContext: [DateTimeNormalizer::FORMAT_KEY => 'Y-m-d'], denormalizationContext: [DateTimeNormalizer::FORMAT_KEY => '!Y-m-d'])]
    public ?\DateTimeImmutable $availableFrom = null;

    #[ApiProperty(schema: ['type' => ['string', 'null'], 'format' => 'date'])]
    #[Context(normalizationContext: [DateTimeNormalizer::FORMAT_KEY => 'Y-m-d'], denormalizationContext: [DateTimeNormalizer::FORMAT_KEY => '!Y-m-d'])]
    public ?\DateTimeImmutable $availableUntil = null;

    /**
     * @var list<string>
     */
    public array $areaTypes = [];
    public ?int $searchRadius = null;

    #[Map(source: 'requester', transform: [PersonName::class, 'givenName'])]
    public ?string $requesterFirstName = null;

    #[Map(source: 'requester', transform: [PersonName::class, 'familyName'])]
    public ?string $requesterLastName = null;
}
