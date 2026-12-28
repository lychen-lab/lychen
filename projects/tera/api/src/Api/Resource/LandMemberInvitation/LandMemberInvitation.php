<?php

namespace App\Api\Resource\LandMemberInvitation;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\QueryParameter;
use ApiPlatform\OpenApi\Model\Operation;
use ApiPlatform\OpenApi\Model\Parameter;
use ApiPlatform\OpenApi\Model\Response as OpenApiResponse;
use App\Api\Resource\LandMemberInvitation\Dto\LandMemberInvitationEmailUnicity;
use App\Api\Resource\LandMemberInvitation\Dto\LandMemberInvitationPatch;
use App\Api\Resource\LandMemberInvitation\Dto\LandMemberInvitationPost;
use App\Api\Security\Subject;
use App\Api\Transform\LandRoleNames;
use App\Api\Transform\LandSummary;
use App\Entity\LandMemberInvitation as LandMemberInvitationEntity;
use App\Filter\EmailFilter;
use App\Filter\LandFilter;
use App\Provider\LandMemberInvitationCheckEmailUnicityProvider;
use App\Security\Voter\LandMemberInvitationVoter;
use App\Workflow\LandMemberInvitation\LandMemberInvitationWorkflowPlace;
use App\Workflow\LandMemberInvitation\LandMemberInvitationWorkflowTransition;
use Lychen\Api\State\WorkflowTransitionProcessor;
use Lychen\Api\Trait\CreatedAtProperty;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Lychen\Api\Transform\RelationToUuid;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Uid\Uuid;

/**
 * An invitation to join a land, by email, with the roles the invitee will get. The invitee
 * reads theirs at /api/land_member_invitations/by_email and accepts or refuses it (one PATCH
 * per transition of its workflow, 409 when its state does not allow it).
 */
#[ApiResource(
    stateOptions: new Options(entityClass: LandMemberInvitationEntity::class),
)]
#[Get(
    uriTemplate: '/land_member_invitations/{uuid}',
    requirements: ['uuid' => Requirement::UUID_V7],
    priority: 10,
    security: "is_granted('".LandMemberInvitationVoter::GET."', ".Subject::ENTITY.')',
)]
#[GetCollection(
    security: "is_granted('".LandMemberInvitationVoter::COLLECTION."')",
    parameters: [
        'land' => new QueryParameter(key: 'land', filter: LandFilter::class),
    ],
)]
#[GetCollection(
    uriTemplate: '/land_member_invitations/by_email',
    security: "is_granted('".LandMemberInvitationVoter::COLLECTION_BY_EMAIL."') and user.getEmail() === request.query.get('email')",
    parameters: [
        'email' => new QueryParameter(
            key: 'email',
            schema: ['type' => 'string'],
            openApi: new Parameter(name: 'email', in: 'query', description: 'Filter by email', required: true, allowEmptyValue: false),
            filter: EmailFilter::class,
            required: true,
        ),
        'state' => new QueryParameter(
            key: 'state',
            schema: ['type' => 'string', 'enum' => LandMemberInvitationWorkflowPlace::PLACES, 'example' => LandMemberInvitationWorkflowPlace::PENDING],
            openApi: new Parameter(name: 'state', in: 'query', description: 'Filter by state', required: false, allowEmptyValue: true),
            filter: 'common.collection_state_filter',
        ),
    ],
)]
#[Get(
    uriTemplate: '/land_member_invitations/check_email_unicity',
    openapi: new Operation(
        responses: [
            Response::HTTP_OK => new OpenApiResponse(
                description: 'Email unicity check result',
                content: new \ArrayObject([
                    'application/json' => [
                        'schema' => ['type' => 'object', 'properties' => ['isUnique' => ['type' => 'boolean']]],
                    ],
                ]),
            ),
            Response::HTTP_BAD_REQUEST => new OpenApiResponse(description: 'Bad request'),
        ],
        summary: 'Check if an email is unique for a given land',
        parameters: [
            new Parameter(name: 'email', in: 'query', description: 'The email to check', required: true, schema: ['type' => 'string']),
            new Parameter(name: 'land', in: 'query', description: 'The uuid of the land to check against', required: true, schema: ['type' => 'string', 'format' => 'uuid']),
        ],
        requestBody: null,
    ),
    security: "is_granted('".LandMemberInvitationVoter::CHECK_EMAIL_UNICITY."')",
    output: LandMemberInvitationEmailUnicity::class,
    priority: 20,
    name: 'land-member-invitation_check-email-unicity',
    provider: LandMemberInvitationCheckEmailUnicityProvider::class,
    map: false,
)]
// The roles given must be roles of the invitation's land: a rule of the entity
// (LandRolesBelongToLand), checked by ValidatingPersistProcessor.
#[Post(
    input: LandMemberInvitationPost::class,
    collectDenormalizationErrors: true,
    securityPostDenormalize: "is_granted('".LandMemberInvitationVoter::POST."', object)",
)]
#[Patch(
    input: LandMemberInvitationPatch::class,
    collectDenormalizationErrors: true,
    security: "is_granted('".LandMemberInvitationVoter::PATCH."', ".Subject::ENTITY.')',
)]
#[Patch(
    uriTemplate: '/land_member_invitations/{uuid}/'.LandMemberInvitationWorkflowTransition::ACCEPT,
    options: ['transition' => LandMemberInvitationWorkflowTransition::ACCEPT],
    name: 'land-member-invitation_accept',
    security: "is_granted('".LandMemberInvitationVoter::ACCEPT."', ".Subject::ENTITY.')',
    input: false,
    map: false,
    processor: WorkflowTransitionProcessor::class,
)]
#[Patch(
    uriTemplate: '/land_member_invitations/{uuid}/'.LandMemberInvitationWorkflowTransition::REFUSE,
    options: ['transition' => LandMemberInvitationWorkflowTransition::REFUSE],
    name: 'land-member-invitation_refuse',
    security: "is_granted('".LandMemberInvitationVoter::REFUSE."', ".Subject::ENTITY.')',
    input: false,
    map: false,
    processor: WorkflowTransitionProcessor::class,
)]
#[Delete(map: false, security: "is_granted('".LandMemberInvitationVoter::DELETE."', ".Subject::ENTITY.')')]
#[Map(source: LandMemberInvitationEntity::class)]
final class LandMemberInvitation
{
    use UuidIdentifierProperty;
    use CreatedAtProperty;

    #[ApiProperty(schema: ['type' => 'string', 'enum' => LandMemberInvitationWorkflowPlace::PLACES])]
    public ?string $state = null;

    public ?string $email = null;

    #[Map(source: 'land', transform: RelationToUuid::class)]
    public ?Uuid $land = null;

    /**
     * The name of the land, for the invitee, who is not a member of it yet.
     */
    #[Map(source: 'land', transform: [LandSummary::class, 'name'])]
    public ?string $landName = null;

    /**
     * @var list<Uuid>
     */
    #[Map(source: 'landRoles', transform: RelationToUuid::class)]
    public array $landRoles = [];

    /**
     * @var list<string>
     */
    #[Map(source: 'landRoles', transform: [LandRoleNames::class, 'of'])]
    public array $landRoleNames = [];

    public ?\DateTimeImmutable $acceptedAt = null;

    public ?\DateTimeImmutable $refusedAt = null;
}
