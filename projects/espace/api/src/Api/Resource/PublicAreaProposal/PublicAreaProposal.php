<?php

namespace App\Api\Resource\PublicAreaProposal;

use ApiPlatform\Doctrine\Orm\Filter\ComparisonFilter;
use ApiPlatform\Doctrine\Orm\Filter\ExactFilter;
use ApiPlatform\Doctrine\Orm\Filter\PartialSearchFilter;
use ApiPlatform\Doctrine\Orm\Filter\SortFilter;
use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\QueryParameter;
use ApiPlatform\OpenApi\Model\Operation as OpenApiOperation;
use App\Api\Output\Photo;
use App\Api\State\PublicAreaProposalProvider;
use App\Doctrine\Filter\NearFilter;
use App\Doctrine\QueryExtension\AreaVisibilityExtension;
use App\Entity\AreaProposal as AreaProposalEntity;
use App\Entity\Enum\AreaType;
use App\Entity\Enum\Compensation;
use App\Entity\Enum\SoilType;
use App\Entity\Enum\SunExposure;
use App\Geocoding\Coordinates;
use App\Security\PublicRead;
use App\Validator\SurfaceComparison;
use Symfony\Component\Serializer\Attribute\Context;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * A published proposal as anyone may read it, signed in or not: the public site's listings.
 * Only published proposals, and only what says nothing of whom it belongs to nor exactly where
 * it is: no proposer, no rejection reason, no altitude, its point rounded to about a kilometre
 * and its first photo only.
 *
 * Mapped by hand (PublicAreaProposalProvider), not with #[Map]: AreaProposal is the one class
 * mapped from the entity. AreaVisibilityExtension keeps the published ones only, for anyone,
 * on these operations (their `publicRead` option); PublicRead opens them to anonymous requests,
 * answers 304 to a request that has their ETag, and limits each address's requests.
 */
#[ApiResource(
    routePrefix: PublicRead::ROUTE_PREFIX,
    stateOptions: new Options(entityClass: AreaProposalEntity::class),
    provider: PublicAreaProposalProvider::class,
    map: false,
    options: [AreaVisibilityExtension::PUBLIC_READ => true],
    cacheHeaders: PublicRead::CACHE_HEADERS,
    // Not for anyone to turn off (?pagination=false), as the shared configuration allows.
    paginationClientEnabled: false,
    paginationItemsPerPage: 12,
    paginationMaximumItemsPerPage: 30,
)]
#[Get(
    uriTemplate: '/area_proposals/{uuid}',
    openapi: new OpenApiOperation(summary: 'Retrieves a published AreaProposal, as anyone may read it (no authentication).'),
)]
#[GetCollection(
    uriTemplate: '/area_proposals',
    openapi: new OpenApiOperation(summary: 'Retrieves the published AreaProposals, as anyone may read them (no authentication).'),
    parameters: [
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
final class PublicAreaProposal
{
    #[ApiProperty(identifier: true)]
    public ?Uuid $uuid = null;

    public ?\DateTimeImmutable $createdAt = null;
    public ?string $title = null;
    public ?string $description = null;
    public ?int $surfaceToShare = null;
    public ?string $city = null;
    public ?string $postalCode = null;

    /**
     * @var list<string>
     */
    public array $activities = [];

    /** Rounded to two decimals, about a kilometre. */
    public ?float $latitude = null;

    /** Rounded to two decimals, about a kilometre. */
    public ?float $longitude = null;

    /** In km, from the `near` point of a search; null without one. */
    public ?float $distance = null;

    public ?AreaType $areaType = null;
    public ?bool $waterAccess = null;
    public ?bool $toolsAvailable = null;
    public ?bool $storageAvailable = null;
    public ?bool $accessibleForReducedMobility = null;
    public ?SunExposure $sunExposure = null;
    public ?SoilType $soilType = null;
    public ?Compensation $compensation = null;

    /**
     * @var list<string>
     */
    public array $rules = [];

    #[ApiProperty(schema: ['type' => ['string', 'null'], 'format' => 'date'])]
    #[Context(normalizationContext: [DateTimeNormalizer::FORMAT_KEY => 'Y-m-d'])]
    public ?\DateTimeImmutable $availableFrom = null;

    #[ApiProperty(schema: ['type' => ['string', 'null'], 'format' => 'date'])]
    #[Context(normalizationContext: [DateTimeNormalizer::FORMAT_KEY => 'Y-m-d'])]
    public ?\DateTimeImmutable $availableUntil = null;

    /**
     * Its first photo, with a URL that shows it for an hour at least; null without any. Without
     * the generated @id, which would differ at each request, and so would the ETag.
     */
    #[ApiProperty(genId: false)]
    public ?Photo $photo = null;
}
