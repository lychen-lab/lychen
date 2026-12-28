<?php

namespace App\Api\Resource\AreaProposal;

use ApiPlatform\Doctrine\Orm\Filter\ComparisonFilter;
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
use App\Api\Output\Photo;
use App\Api\Resource\AreaProposal\Dto\AreaProposalPatch;
use App\Api\Resource\AreaProposal\Dto\AreaProposalPost;
use App\Api\Resource\AreaProposal\Dto\AreaProposalReject;
use App\Api\Resource\AreaProposalPhoto\AreaProposalPhoto as AreaProposalPhotoResource;
use App\Api\Resource\AreaProposalPhoto\Dto\AreaProposalPhotoPost;
use App\Api\State\DeleteAreaProposalProcessor;
use App\Api\State\DraftContentProcessor;
use App\Api\State\GeolocateProcessor;
use App\Api\State\Photo\AddPhotoProcessor;
use App\Api\Trait\ActivitiesAsStringTrait;
use App\Api\Trait\PlaceTrait;
use App\Api\Trait\UninitializedUuidIdentifierProperty;
use App\Api\Transform\DistanceFromSearchPoint;
use App\Api\Transform\OwnedByCurrentUser;
use App\Api\Transform\PersonName;
use App\Api\Transform\ReadyPhotos;
use App\Doctrine\Filter\MineFilter;
use App\Doctrine\Filter\NearFilter;
use App\Entity\AreaProposal as AreaProposalEntity;
use App\Entity\Enum\AreaType;
use App\Entity\Enum\Compensation;
use App\Entity\Enum\SoilType;
use App\Entity\Enum\SunExposure;
use App\Geocoding\Coordinates;
use App\Geocoding\PublicLocation;
use App\Validator\SurfaceComparison;
use App\Workflow\AreaProposal\AreaProposalWorkflow;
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
 * Keep this the only class mapped from the AreaProposal entity: Symfony registers a
 * single reverse mapping per source class, so property-level #[Map] attributes of a
 * second DTO would be ignored. Visibility is enforced by AreaVisibilityExtension.
 */
#[ApiResource(
    stateOptions: new Options(entityClass: AreaProposalEntity::class),
)]
#[Get]
// Keep it after the plain Get, which IRIs are generated from.
#[Get(
    uriTemplate: '/area_proposals/{uuid}/workflow_mermaid',
    openapi: new OpenApiOperation(summary: 'Retrieves the Mermaid diagram of the AreaProposal workflow, current place outlined.'),
    output: WorkflowDiagram::class,
    provider: WorkflowDiagramProvider::class,
    map: false,
)]
// The subtotals of the collection, by place: its filters but `place` (every place is
// counted, for the tabs of a list) and the sort. Keep them in step with the GetCollection's.
#[Get(
    uriTemplate: '/area_proposals/place_counts',
    routePriority: 1,
    openapi: new OpenApiOperation(summary: 'Counts the AreaProposals the user may see by workflow place, under the filters of the collection.'),
    options: ['countBy' => 'place'],
    parameters: [
        'mine' => new QueryParameter(
            schema: ['type' => 'boolean'],
            filter: MineFilter::class,
            property: 'proposer',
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
        'areaType' => new QueryParameter(
            schema: ['type' => 'string', 'enum' => AreaType::VALUES],
            filter: new ExactFilter(),
            property: 'areaType',
            description: 'Filter by kind of space',
        ),
        'surfaceToShare' => new QueryParameter(
            filter: new ComparisonFilter(new ExactFilter()),
            property: 'surfaceToShare',
            constraints: [new SurfaceComparison()],
            description: 'Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)',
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
            schema: ['type' => 'string', 'enum' => AreaProposalWorkflow::PLACES],
            filter: new ExactFilter(),
            property: 'place',
            description: 'Filter by workflow place',
        ),
        'mine' => new QueryParameter(
            schema: ['type' => 'boolean'],
            filter: MineFilter::class,
            property: 'proposer',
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
        'areaType' => new QueryParameter(
            schema: ['type' => 'string', 'enum' => AreaType::VALUES],
            filter: new ExactFilter(),
            property: 'areaType',
            description: 'Filter by kind of space',
        ),
        'surfaceToShare' => new QueryParameter(
            filter: new ComparisonFilter(new ExactFilter()),
            property: 'surfaceToShare',
            constraints: [new SurfaceComparison()],
            description: 'Filter by surface to share, in m²: surfaceToShare[gte]=100 (also gt, lt, lte, between=50..200)',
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
#[Post(input: AreaProposalPost::class, collectDenormalizationErrors: true, processor: GeolocateProcessor::class)]
// Only a draft can be edited (409 otherwise).
#[Patch(input: AreaProposalPatch::class, collectDenormalizationErrors: true, processor: DraftContentProcessor::class)]
// One PATCH per workflow transition. map: false hands the entity itself to the processor,
// which applies the transition and answers with this resource mapped from it (409 when
// the current place does not allow it). Who reaches which transition is decided by
// AreaVisibilityExtension: the owner submits and archives, moderators decide.
#[Patch(
    uriTemplate: '/area_proposals/{uuid}/'.AreaProposalWorkflow::TRANSITION_SUBMIT,
    openapi: new OpenApiOperation(summary: 'Submits the draft AreaProposal to moderation (owner only).'),
    options: ['transition' => AreaProposalWorkflow::TRANSITION_SUBMIT],
    input: false,
    map: false,
    processor: WorkflowTransitionProcessor::class,
)]
#[Patch(
    uriTemplate: '/area_proposals/{uuid}/'.AreaProposalWorkflow::TRANSITION_PUBLISH,
    openapi: new OpenApiOperation(summary: 'Publishes the AreaProposal waiting for verification (moderators only).'),
    options: ['transition' => AreaProposalWorkflow::TRANSITION_PUBLISH],
    input: false,
    map: false,
    processor: WorkflowTransitionProcessor::class,
)]
#[Patch(
    uriTemplate: '/area_proposals/{uuid}/'.AreaProposalWorkflow::TRANSITION_REJECT,
    openapi: new OpenApiOperation(summary: 'Sends the AreaProposal back to its owner as a draft, with the reason (moderators only).'),
    options: ['transition' => AreaProposalWorkflow::TRANSITION_REJECT],
    input: AreaProposalReject::class,
    map: false,
    processor: WorkflowTransitionProcessor::class,
)]
#[Patch(
    uriTemplate: '/area_proposals/{uuid}/'.AreaProposalWorkflow::TRANSITION_ARCHIVE,
    openapi: new OpenApiOperation(summary: 'Archives the AreaProposal (owner only).'),
    options: ['transition' => AreaProposalWorkflow::TRANSITION_ARCHIVE],
    input: false,
    map: false,
    processor: WorkflowTransitionProcessor::class,
)]
// Adds a pending photo to a draft and answers with it, its upload URL included: the browser PUTs
// the file there, then confirms it (AreaProposalPhoto). The provider reads the proposal, its
// owner's only (AreaVisibilityExtension).
#[Post(
    uriTemplate: '/area_proposals/{uuid}/photos',
    openapi: new OpenApiOperation(summary: 'Adds a photo to the draft AreaProposal: answers with the URL to upload it to (owner only).'),
    read: true,
    // A POST reads nothing by default, and finds nothing without a 404.
    throwOnNotFound: true,
    input: AreaProposalPhotoPost::class,
    output: AreaProposalPhotoResource::class,
    map: false,
    processor: AddPhotoProcessor::class,
)]
// A deletion needs no representation: skip mapping the entity to the resource and back.
// A 409 once someone contacted its owner about it.
#[Delete(map: false, processor: DeleteAreaProposalProcessor::class)]
#[Map(source: AreaProposalEntity::class)]
final class AreaProposal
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
    public ?int $surfaceTotal = null;
    public ?int $surfaceToShare = null;
    public ?string $city = null;
    public ?int $altitude = null;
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
    public ?AreaType $areaType = null;
    public ?bool $waterAccess = null;
    public ?bool $toolsAvailable = null;
    public ?bool $storageAvailable = null;
    public ?bool $accessibleForReducedMobility = null;
    public ?SunExposure $sunExposure = null;
    public ?SoilType $soilType = null;

    /**
     * @var list<string>
     */
    public array $rules = [];
    public ?Compensation $compensation = null;

    /**
     * Its ready photos in their order, the first one its cover, each with a URL that shows it
     * for an hour.
     *
     * @var list<Photo>
     */
    #[Map(transform: ReadyPhotos::class)]
    public array $photos = [];

    #[Map(source: 'proposer', transform: [PersonName::class, 'givenName'])]
    public ?string $proposerFirstName = null;

    #[Map(source: 'proposer', transform: [PersonName::class, 'familyName'])]
    public ?string $proposerLastName = null;

    /** Whether the user proposed it; never in a Mercure update. */
    #[Map(source: 'proposer', transform: OwnedByCurrentUser::class)]
    public ?bool $mine = null;
}
