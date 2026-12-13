<?php

namespace App\Api\Resource\AreaProposal;

use ApiPlatform\Doctrine\Orm\Filter\ExactFilter;
use ApiPlatform\Doctrine\Orm\Filter\PartialSearchFilter;
use ApiPlatform\Doctrine\Orm\Filter\SortFilter;
use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\QueryParameter;
use ApiPlatform\OpenApi\Model\Operation as OpenApiOperation;
use App\Api\Resource\AreaProposal\Dto\AreaProposalPatch;
use App\Api\Resource\AreaProposal\Dto\AreaProposalPost;
use App\Api\Resource\AreaProposal\Dto\AreaProposalReject;
use App\Api\State\DraftContentProcessor;
use App\Api\Trait\ActivitiesAsStringTrait;
use App\Api\Trait\PlaceTrait;
use App\Api\Trait\UninitializedUuidIdentifierProperty;
use App\Api\Transform\PersonName;
use App\Doctrine\Filter\MineFilter;
use App\Entity\AreaProposal as AreaProposalEntity;
use App\Workflow\AreaProposal\AreaProposalWorkflow;
use Lychen\Api\Output\Counts;
use Lychen\Api\Output\WorkflowDiagram;
use Lychen\Api\State\CountByProvider;
use Lychen\Api\State\WorkflowDiagramProvider;
use Lychen\Api\State\WorkflowTransitionProcessor;
use Lychen\Api\Trait\CreatedAtProperty;
use Symfony\Component\ObjectMapper\Attribute\Map;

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
        'order[createdAt]' => new QueryParameter(
            filter: new SortFilter(),
            property: 'createdAt',
        ),
    ],
)]
#[Post(input: AreaProposalPost::class, collectDenormalizationErrors: true)]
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
// A deletion needs no representation: skip mapping the entity to the resource and back.
#[Delete(map: false)]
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

    #[Map(source: 'proposer', transform: [PersonName::class, 'givenName'])]
    public ?string $proposerFirstName = null;

    #[Map(source: 'proposer', transform: [PersonName::class, 'familyName'])]
    public ?string $proposerLastName = null;
}
