<?php

namespace App\Api\Resource\LandProposal;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\QueryParameter;
use ApiPlatform\OpenApi\Model\Parameter;
use App\Api\Resource\LandProposal\Dto\LandProposalPatch;
use App\Api\Resource\LandProposal\Dto\LandProposalPost;
use App\Api\Security\Subject;
use App\Api\Transform\LandSummary;
use App\Constant\GardeningLevel;
use App\Constant\LandInteractionMode;
use App\Constant\LandSharingCondition;
use App\Constant\Orientation;
use App\Constant\SoilType;
use App\Entity\LandProposal as LandProposalEntity;
use App\Filter\JsonbContainsFilter;
use App\Filter\LandFilter;
use App\Security\Voter\LandProposalVoter;
use App\Workflow\LandProposal\LandProposalWorkflowPlace;
use App\Workflow\LandProposal\LandProposalWorkflowTransition;
use Lychen\Api\State\WorkflowTransitionProcessor;
use Lychen\Api\Trait\CreatedAtProperty;
use Lychen\Api\Trait\UpdatedAtProperty;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Lychen\Api\Transform\RelationToUuid;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Uid\Uuid;

/**
 * A land offered to gardeners. /api/land_proposals lists a land's own (`land` required),
 * /api/land_proposals/public every published one but those of the user's lands
 * (LandProposalExtension), with what a reader who is not a member may know of the land
 * (`landName`, `landSurface`, `landAltitude`, `landCity`). Its state follows its workflow, one
 * PATCH per transition (409 when its state does not allow it).
 */
#[ApiResource(
    stateOptions: new Options(entityClass: LandProposalEntity::class),
)]
// The requirement keeps /land_proposals/public off this route.
#[Get(
    requirements: ['uuid' => Requirement::UUID_V7],
    security: "is_granted('".LandProposalVoter::GET."', ".Subject::ENTITY.')',
)]
#[GetCollection(
    security: "is_granted('".LandProposalVoter::COLLECTION."')",
    parameters: [
        'order[:property]' => new QueryParameter(filter: 'land_proposal.order_filter'),
        'land' => new QueryParameter(key: 'land', filter: LandFilter::class),
        'state' => new QueryParameter(
            key: 'state',
            schema: ['type' => 'string', 'enum' => LandProposalWorkflowPlace::PLACES, 'example' => LandProposalWorkflowPlace::ARCHIVED],
            openApi: new Parameter(name: 'state', in: 'query', description: 'Filter by state', required: false, allowEmptyValue: true),
            filter: 'common.collection_state_filter',
        ),
    ],
)]
#[GetCollection(
    uriTemplate: '/land_proposals/public',
    name: 'land-proposal_collection-public',
    security: "is_granted('".LandProposalVoter::COLLECTION_PUBLIC."')",
    parameters: [
        'order[:property]' => new QueryParameter(filter: 'land_proposal.order_filter'),
        'preferredInteractionMode' => new QueryParameter(
            key: 'preferredInteractionMode',
            openApi: new Parameter(name: 'preferredInteractionMode', in: 'query', description: 'Filter by preferred interaction mode', required: false, allowEmptyValue: true),
            filter: 'land_proposal.preferred_interaction_mode_filter',
        ),
        'sharingConditions' => new QueryParameter(
            key: 'sharingConditions',
            openApi: new Parameter(name: 'sharingConditions', in: 'query', description: 'Filter by sharing conditions', required: false, allowEmptyValue: true),
            filter: JsonbContainsFilter::class,
        ),
    ],
)]
// A land has a single draft or published proposal: a rule of the entity
// (LandProposalOnlyOneStatePerLand), checked by ValidatingPersistProcessor, publish included.
#[Post(
    input: LandProposalPost::class,
    collectDenormalizationErrors: true,
    securityPostDenormalize: "is_granted('".LandProposalVoter::POST."', object)",
)]
#[Patch(input: LandProposalPatch::class, collectDenormalizationErrors: true, security: "is_granted('".LandProposalVoter::PATCH."', ".Subject::ENTITY.')')]
#[Patch(
    uriTemplate: '/land_proposals/{uuid}/'.LandProposalWorkflowTransition::PUBLISH,
    options: ['transition' => LandProposalWorkflowTransition::PUBLISH],
    security: "is_granted('".LandProposalVoter::PUBLISH."', ".Subject::ENTITY.')',
    input: false,
    map: false,
    processor: WorkflowTransitionProcessor::class,
)]
#[Patch(
    uriTemplate: '/land_proposals/{uuid}/'.LandProposalWorkflowTransition::ARCHIVE,
    options: ['transition' => LandProposalWorkflowTransition::ARCHIVE],
    security: "is_granted('".LandProposalVoter::ARCHIVE."', ".Subject::ENTITY.')',
    input: false,
    map: false,
    processor: WorkflowTransitionProcessor::class,
)]
#[Delete(map: false, security: "is_granted('".LandProposalVoter::DELETE."', ".Subject::ENTITY.')')]
#[Map(source: LandProposalEntity::class)]
final class LandProposal
{
    use UuidIdentifierProperty;
    use CreatedAtProperty;
    use UpdatedAtProperty;

    public ?string $title = null;

    /**
     * Tiptap JSON document.
     *
     * @var array<string, mixed>|null
     */
    #[ApiProperty(schema: ['type' => 'object', 'additionalProperties' => true])]
    public ?array $description = null;

    #[ApiProperty(schema: ['type' => 'string', 'enum' => SoilType::ALL])]
    public ?string $soilType = null;

    #[ApiProperty(schema: ['type' => 'string', 'enum' => Orientation::ALL])]
    public ?string $orientation = null;

    public ?bool $hasParking = null;

    public ?bool $hasTools = null;

    public ?bool $hasShed = null;

    public ?bool $hasWaterPoint = null;

    public ?bool $hasIndependentAccess = null;

    public ?string $gardenState = null;

    #[ApiProperty(schema: ['type' => 'string', 'enum' => LandInteractionMode::ALL])]
    public ?string $preferredInteractionMode = null;

    #[ApiProperty(schema: ['type' => 'string', 'enum' => GardeningLevel::ALL])]
    public ?string $gardeningLevel = null;

    #[ApiProperty(schema: ['type' => 'string', 'enum' => GardeningLevel::ALL])]
    public ?string $lookingForGardenerLevel = null;

    public ?int $gardenTotalSurface = null;

    public ?bool $foodSecurityParticipation = null;

    /**
     * @var list<string>|null
     */
    #[ApiProperty(schema: ['type' => 'array', 'items' => ['type' => 'string', 'enum' => LandSharingCondition::ALL]])]
    public ?array $sharingConditions = null;

    #[ApiProperty(schema: ['type' => 'string', 'enum' => LandProposalWorkflowPlace::PLACES])]
    public ?string $state = null;

    public ?\DateTimeImmutable $publishedAt = null;

    public ?\DateTimeImmutable $archivedAt = null;

    public ?\DateTimeImmutable $expirationDate = null;

    #[Map(source: 'land', transform: RelationToUuid::class)]
    public ?Uuid $land = null;

    #[Map(source: 'land', transform: [LandSummary::class, 'name'])]
    public ?string $landName = null;

    #[Map(source: 'land', transform: [LandSummary::class, 'surface'])]
    public ?int $landSurface = null;

    #[Map(source: 'land', transform: [LandSummary::class, 'altitude'])]
    public ?int $landAltitude = null;

    #[Map(source: 'land', transform: [LandSummary::class, 'city'])]
    public ?string $landCity = null;
}
