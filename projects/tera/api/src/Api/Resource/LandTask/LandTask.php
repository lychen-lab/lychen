<?php

namespace App\Api\Resource\LandTask;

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
use App\Api\Resource\LandTask\Dto\LandTaskPatch;
use App\Api\Resource\LandTask\Dto\LandTaskPost;
use App\Api\Security\Subject;
use App\Entity\LandTask as LandTaskEntity;
use App\Filter\LandFilter;
use App\Security\Voter\LandTaskVoter;
use App\Workflow\LandTask\LandTaskWorkflowPlace;
use App\Workflow\LandTask\LandTaskWorkflowTransition;
use Lychen\Api\State\WorkflowTransitionProcessor;
use Lychen\Api\Trait\CreatedAtProperty;
use Lychen\Api\Trait\UpdatedAtProperty;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Lychen\Api\Transform\RelationToUuid;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;

/**
 * A task to do on a land, possibly in one of its areas. Its state follows its workflow, one
 * PATCH per transition (409 when its state does not allow it).
 */
#[ApiResource(
    stateOptions: new Options(entityClass: LandTaskEntity::class),
)]
#[Get(security: "is_granted('".LandTaskVoter::GET."', ".Subject::ENTITY.')')]
#[GetCollection(
    security: "is_granted('".LandTaskVoter::COLLECTION."')",
    parameters: [
        'land' => new QueryParameter(key: 'land', filter: LandFilter::class),
        'order[:property]' => new QueryParameter(filter: 'land_task.order_filter'),
        'state' => new QueryParameter(
            key: 'state',
            schema: ['type' => 'string', 'enum' => LandTaskWorkflowPlace::PLACES, 'example' => LandTaskWorkflowPlace::TO_BE_DONE],
            openApi: new Parameter(name: 'state', in: 'query', description: 'Filter by state', required: false, allowEmptyValue: true),
            filter: 'land_task.state_filter',
        ),
    ],
)]
// A due date before the start date is refused whichever is sent: a rule of the entity, checked
// by ValidatingPersistProcessor.
#[Post(
    input: LandTaskPost::class,
    collectDenormalizationErrors: true,
    securityPostDenormalize: "is_granted('".LandTaskVoter::POST."', object)",
)]
#[Patch(
    input: LandTaskPatch::class,
    collectDenormalizationErrors: true,
    security: "is_granted('".LandTaskVoter::PATCH."', ".Subject::ENTITY.')',
)]
#[Patch(
    uriTemplate: '/land_tasks/{uuid}/'.LandTaskWorkflowTransition::MARK_AS_DONE,
    options: ['transition' => LandTaskWorkflowTransition::MARK_AS_DONE],
    security: "is_granted('".LandTaskVoter::MARK_AS_DONE."', ".Subject::ENTITY.')',
    input: false,
    map: false,
    processor: WorkflowTransitionProcessor::class,
)]
#[Patch(
    uriTemplate: '/land_tasks/{uuid}/'.LandTaskWorkflowTransition::MARK_AS_IN_PROGRESS,
    options: ['transition' => LandTaskWorkflowTransition::MARK_AS_IN_PROGRESS],
    security: "is_granted('".LandTaskVoter::MARK_AS_IN_PROGRESS."', ".Subject::ENTITY.')',
    input: false,
    map: false,
    processor: WorkflowTransitionProcessor::class,
)]
#[Delete(map: false, security: "is_granted('".LandTaskVoter::DELETE."', ".Subject::ENTITY.')')]
#[Map(source: LandTaskEntity::class)]
final class LandTask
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
    public ?array $content = null;

    public ?\DateTimeInterface $startDate = null;

    public ?\DateTimeInterface $dueDate = null;

    #[ApiProperty(schema: ['type' => 'string', 'enum' => LandTaskWorkflowPlace::PLACES, 'example' => LandTaskWorkflowPlace::TO_BE_DONE])]
    public ?string $state = null;

    #[Map(source: 'land', transform: RelationToUuid::class)]
    public ?Uuid $land = null;

    #[Map(source: 'landArea', transform: RelationToUuid::class)]
    public ?Uuid $landArea = null;
}
