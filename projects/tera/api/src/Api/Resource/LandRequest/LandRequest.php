<?php

namespace App\Api\Resource\LandRequest;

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
use App\Api\Resource\LandRequest\Dto\LandRequestPatch;
use App\Api\Resource\LandRequest\Dto\LandRequestPost;
use App\Api\Security\Subject;
use App\Constant\GardeningLevel;
use App\Constant\LandInteractionMode;
use App\Constant\LandSharingCondition;
use App\Entity\LandRequest as LandRequestEntity;
use App\Security\Voter\LandRequestVoter;
use App\Workflow\LandRequest\LandRequestWorkflowPlace;
use App\Workflow\LandRequest\LandRequestWorkflowTransition;
use Lychen\Api\State\WorkflowTransitionProcessor;
use Lychen\Api\Trait\CreatedAtProperty;
use Lychen\Api\Trait\UpdatedAtProperty;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Routing\Requirement\Requirement;

/**
 * A person looking for a land to garden. /api/land_requests lists the person's own (whatever
 * their state), /api/land_requests/public the others' published ones (LandRequestExtension).
 * Its state follows its workflow, one PATCH per transition (409 when its state does not allow it).
 */
#[ApiResource(
    stateOptions: new Options(entityClass: LandRequestEntity::class),
)]
// The requirement keeps /land_requests/public off this route.
#[Get(
    requirements: ['uuid' => Requirement::UUID_V7],
    security: "is_granted('".LandRequestVoter::GET."', ".Subject::ENTITY.')',
)]
#[GetCollection(
    security: "is_granted('".LandRequestVoter::COLLECTION."')",
    parameters: [
        'order[:property]' => new QueryParameter(filter: 'land_request.order_filter'),
        'state' => new QueryParameter(
            key: 'state',
            schema: ['type' => 'string', 'enum' => LandRequestWorkflowPlace::PLACES, 'example' => LandRequestWorkflowPlace::ARCHIVED],
            openApi: new Parameter(name: 'state', in: 'query', description: 'Filter by state', required: false, allowEmptyValue: true),
            filter: 'common.collection_state_filter',
        ),
    ],
)]
#[GetCollection(
    uriTemplate: '/land_requests/public',
    security: "is_granted('".LandRequestVoter::COLLECTION_PUBLIC."')",
    parameters: [
        'order[:property]' => new QueryParameter(filter: 'land_request.order_filter'),
    ],
)]
// A person has a single draft or published request: a rule of the entity (UniqueStatePerPerson),
// checked by ValidatingPersistProcessor, publish included.
#[Post(
    input: LandRequestPost::class,
    collectDenormalizationErrors: true,
    security: "is_granted('".LandRequestVoter::POST."')",
)]
#[Patch(input: LandRequestPatch::class, collectDenormalizationErrors: true, security: "is_granted('".LandRequestVoter::PATCH."', ".Subject::ENTITY.')')]
#[Patch(
    uriTemplate: '/land_requests/{uuid}/'.LandRequestWorkflowTransition::PUBLISH,
    options: ['transition' => LandRequestWorkflowTransition::PUBLISH],
    security: "is_granted('".LandRequestVoter::PUBLISH."', ".Subject::ENTITY.')',
    input: false,
    map: false,
    processor: WorkflowTransitionProcessor::class,
)]
#[Patch(
    uriTemplate: '/land_requests/{uuid}/'.LandRequestWorkflowTransition::ARCHIVE,
    options: ['transition' => LandRequestWorkflowTransition::ARCHIVE],
    security: "is_granted('".LandRequestVoter::ARCHIVE."', ".Subject::ENTITY.')',
    input: false,
    map: false,
    processor: WorkflowTransitionProcessor::class,
)]
#[Delete(map: false, security: "is_granted('".LandRequestVoter::DELETE."', ".Subject::ENTITY.')')]
#[Map(source: LandRequestEntity::class)]
final class LandRequest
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
    public ?array $message = null;

    public ?int $minimumSurfaceWanted = null;

    #[ApiProperty(schema: ['type' => 'string', 'enum' => GardeningLevel::ALL])]
    public ?string $gardeningLevel = null;

    public ?bool $hasTools = null;

    #[ApiProperty(schema: ['type' => 'string', 'enum' => LandInteractionMode::ALL])]
    public ?string $preferredInteractionMode = null;

    public ?bool $supportsLocalFoodSecurity = null;

    /**
     * @var list<string>|null
     */
    #[ApiProperty(schema: ['type' => 'array', 'items' => ['type' => 'string', 'enum' => LandSharingCondition::ALL]])]
    public ?array $sharingConditions = null;

    #[ApiProperty(schema: ['type' => 'string', 'enum' => LandRequestWorkflowPlace::PLACES])]
    public ?string $state = null;

    public ?\DateTimeImmutable $publishedAt = null;

    public ?\DateTimeImmutable $archivedAt = null;

    public ?\DateTimeImmutable $expirationDate = null;
}
