<?php

namespace App\Api\Resource\AreaMatch;

use ApiPlatform\Doctrine\Orm\Filter\ExactFilter;
use ApiPlatform\Doctrine\Orm\Filter\SortFilter;
use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\QueryParameter;
use ApiPlatform\OpenApi\Model\Operation as OpenApiOperation;
use App\Api\Resource\AreaMatch\Dto\AreaMatchPost;
use App\Api\Resource\AreaMatchMessage\AreaMatchMessage as AreaMatchMessageResource;
use App\Api\Resource\AreaMatchMessage\Dto\AreaMatchMessagePost;
use App\Api\State\AreaMatch\CreateAreaMatchProcessor;
use App\Api\State\AreaMatch\MarkAreaMatchReadProcessor;
use App\Api\State\AreaMatch\SendAreaMatchMessageProcessor;
use App\Api\Trait\PlaceTrait;
use App\Api\Trait\UninitializedUuidIdentifierProperty;
use App\Api\Transform\AreaMatchFields;
use App\Api\Transform\CurrentParty;
use App\Api\Transform\UnreadMessages;
use App\Doctrine\Filter\AreaMatchRoleFilter;
use App\Doctrine\QueryExtension\AreaMatchPartyExtension;
use App\Entity\AreaMatch as AreaMatchEntity;
use App\Workflow\AreaMatch\AreaMatchWorkflow;
use Lychen\Api\Output\Counts;
use Lychen\Api\State\CountByProvider;
use Lychen\Api\State\WorkflowTransitionProcessor;
use Lychen\Api\Trait\CreatedAtProperty;
use Symfony\Component\ObjectMapper\Attribute\Map;

/**
 * A contact between a person looking for a space and a published proposal's owner, as either
 * party reads it: nobody else reaches it (AreaMatchPartyExtension: 404). The requester asks with
 * their first words (POST), the owner accepts or declines, the requester cancels or, once
 * accepted, confirms the agreement; one PATCH per transition, 409 when its place does not allow
 * it, 404 for the other party. Once accepted, both write to each other (`/messages`).
 *
 * Keep this the only class mapped from the AreaMatch entity (see AreaProposal's).
 */
#[ApiResource(
    stateOptions: new Options(entityClass: AreaMatchEntity::class),
)]
#[Get]
#[Get(
    uriTemplate: '/area_matches/place_counts',
    routePriority: 1,
    openapi: new OpenApiOperation(summary: 'Counts the user\'s AreaMatches by workflow place, under the role filter of the collection.'),
    options: ['countBy' => 'place'],
    parameters: [
        'role' => new QueryParameter(
            schema: ['type' => 'string', 'enum' => [CurrentParty::OWNER, CurrentParty::REQUESTER]],
            filter: AreaMatchRoleFilter::class,
            description: 'owner: the contacts the user received, on their proposals; requester: those they asked for',
        ),
    ],
    output: Counts::class,
    map: false,
    provider: CountByProvider::class,
)]
#[GetCollection(
    // The latest activity first: a contact someone just wrote in is never pages away.
    order: ['lastActivityAt' => 'DESC', 'id' => 'DESC'],
    parameters: [
        'role' => new QueryParameter(
            schema: ['type' => 'string', 'enum' => [CurrentParty::OWNER, CurrentParty::REQUESTER]],
            filter: AreaMatchRoleFilter::class,
            description: 'owner: the contacts the user received, on their proposals; requester: those they asked for',
        ),
        'place' => new QueryParameter(
            schema: ['type' => 'string', 'enum' => AreaMatchWorkflow::PLACES],
            filter: new ExactFilter(),
            property: 'place',
            description: 'Filter by workflow place',
        ),
        'order[createdAt]' => new QueryParameter(
            filter: new SortFilter(),
            property: 'createdAt',
        ),
    ],
)]
#[Post(
    openapi: new OpenApiOperation(summary: 'Asks a published AreaProposal\'s owner for a contact, with the first words they read (10 a day at most).'),
    input: AreaMatchPost::class,
    map: false,
    processor: CreateAreaMatchProcessor::class,
)]
#[Patch(
    uriTemplate: '/area_matches/{uuid}/'.AreaMatchWorkflow::TRANSITION_ACCEPT,
    openapi: new OpenApiOperation(summary: 'Accepts the contact: both parties may then write (the proposal\'s owner only).'),
    options: ['transition' => AreaMatchWorkflow::TRANSITION_ACCEPT, AreaMatchPartyExtension::PARTY => CurrentParty::OWNER],
    input: false,
    map: false,
    processor: WorkflowTransitionProcessor::class,
)]
#[Patch(
    uriTemplate: '/area_matches/{uuid}/'.AreaMatchWorkflow::TRANSITION_DECLINE,
    openapi: new OpenApiOperation(summary: 'Declines the contact (the proposal\'s owner only).'),
    options: ['transition' => AreaMatchWorkflow::TRANSITION_DECLINE, AreaMatchPartyExtension::PARTY => CurrentParty::OWNER],
    input: false,
    map: false,
    processor: WorkflowTransitionProcessor::class,
)]
#[Patch(
    uriTemplate: '/area_matches/{uuid}/'.AreaMatchWorkflow::TRANSITION_CANCEL,
    openapi: new OpenApiOperation(summary: 'Withdraws the contact, requested or accepted (the requester only).'),
    options: ['transition' => AreaMatchWorkflow::TRANSITION_CANCEL, AreaMatchPartyExtension::PARTY => CurrentParty::REQUESTER],
    input: false,
    map: false,
    processor: WorkflowTransitionProcessor::class,
)]
#[Patch(
    uriTemplate: '/area_matches/{uuid}/'.AreaMatchWorkflow::TRANSITION_AGREE,
    openapi: new OpenApiOperation(summary: 'Confirms the agreement of an accepted contact, which closes the request it answers (the requester only).'),
    options: ['transition' => AreaMatchWorkflow::TRANSITION_AGREE, AreaMatchPartyExtension::PARTY => CurrentParty::REQUESTER],
    input: false,
    map: false,
    processor: WorkflowTransitionProcessor::class,
)]
#[Patch(
    uriTemplate: '/area_matches/{uuid}/read',
    openapi: new OpenApiOperation(summary: 'Marks the other party\'s messages of the contact as read by the user.'),
    input: false,
    map: false,
    processor: MarkAreaMatchReadProcessor::class,
)]
#[Post(
    uriTemplate: '/area_matches/{uuid}/messages',
    openapi: new OpenApiOperation(summary: 'Writes to the other party of an accepted contact (2,000 characters at most).'),
    read: true,
    throwOnNotFound: true,
    input: AreaMatchMessagePost::class,
    output: AreaMatchMessageResource::class,
    map: false,
    processor: SendAreaMatchMessageProcessor::class,
)]
#[Map(source: AreaMatchEntity::class)]
final class AreaMatch
{
    use UninitializedUuidIdentifierProperty;
    use CreatedAtProperty;
    use PlaceTrait;

    #[Map(source: 'proposal', transform: [AreaMatchFields::class, 'uuidOf'])]
    public ?string $proposalId = null;

    #[Map(source: 'proposal', transform: [AreaMatchFields::class, 'proposalTitle'])]
    public ?string $proposalTitle = null;

    #[Map(source: 'proposal', transform: [AreaMatchFields::class, 'proposalCity'])]
    public ?string $proposalCity = null;

    /** The requester's request it answers, if any. */
    #[Map(source: 'request', transform: [AreaMatchFields::class, 'uuidOf'])]
    public ?string $requestId = null;

    /** The requester's first words, visible from the request on. */
    public ?string $introduction = null;

    /** Unanswered by then, the request expires. */
    public ?\DateTimeImmutable $respondBy = null;
    public ?\DateTimeImmutable $answeredAt = null;
    public ?\DateTimeImmutable $endedAt = null;

    #[Map(source: 'requester', transform: [AreaMatchFields::class, 'givenName'])]
    public ?string $requesterFirstName = null;

    #[Map(source: 'proposal', transform: [AreaMatchFields::class, 'ownerGivenName'])]
    public ?string $ownerFirstName = null;

    /** The latest message of the conversation, up to 140 characters: a list's preview. */
    #[Map(source: 'messages', transform: [AreaMatchFields::class, 'lastMessage'])]
    public ?string $lastMessage = null;

    #[Map(source: 'messages', transform: [AreaMatchFields::class, 'lastMessageAt'])]
    public ?\DateTimeImmutable $lastMessageAt = null;

    /** The user's side of the contact: `owner` (of the proposal) or `requester`. */
    #[Map(source: 'place', transform: CurrentParty::class)]
    public ?string $myRole = null;

    /** How many of the other party's messages the user has not read. */
    #[Map(source: 'place', transform: UnreadMessages::class)]
    public ?int $unreadMessages = null;
}
