<?php

namespace App\Api\Resource\LandMember;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\QueryParameter;
use App\Api\Resource\LandMember\Dto\LandMemberPatch;
use App\Api\Security\Subject;
use App\Api\Transform\LandRoleNames;
use App\Api\Transform\PersonName;
use App\Entity\LandMember as LandMemberEntity;
use App\Filter\LandFilter;
use App\Provider\LandMembersMeProvider;
use App\Security\Voter\LandMemberVoter;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Lychen\Api\Transform\RelationToUuid;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Component\Uid\Uuid;

/**
 * A person's membership of a land: their roles, hence their permissions there.
 *
 * GET /api/land_members/me?land={uuid} is the current user's own membership of that land, with
 * the permissions it grants (`permissions`, every permission of its roles): what a screen
 * checks before offering an action.
 */
#[ApiResource(
    stateOptions: new Options(entityClass: LandMemberEntity::class),
)]
#[Get(
    uriTemplate: '/land_members/{uuid}',
    requirements: ['uuid' => Requirement::UUID_V7],
    security: "is_granted('".LandMemberVoter::GET."', ".Subject::ENTITY.')',
)]
#[GetCollection(
    security: "is_granted('".LandMemberVoter::COLLECTION."')",
    parameters: [
        'land' => new QueryParameter(key: 'land', filter: LandFilter::class),
    ],
)]
#[Get(
    uriTemplate: '/land_members/me',
    priority: 10,
    name: 'land-member_me',
    provider: LandMembersMeProvider::class,
    security: "is_granted('".LandMemberVoter::ME."')",
    parameters: [
        'land' => new QueryParameter(key: 'land', filter: LandFilter::class),
    ],
)]
// The roles given must be roles of the member's land: a rule of the entity
// (LandRolesBelongToLand), checked by ValidatingPersistProcessor.
#[Patch(
    input: LandMemberPatch::class,
    collectDenormalizationErrors: true,
    security: "is_granted('".LandMemberVoter::PATCH."', ".Subject::ENTITY.')',
)]
#[Delete(map: false, security: "is_granted('".LandMemberVoter::DELETE."', ".Subject::ENTITY.')')]
#[Map(source: LandMemberEntity::class)]
final class LandMember
{
    use UuidIdentifierProperty;

    public ?\DateTimeImmutable $joinedAt = null;

    public ?bool $owner = null;

    #[Map(source: 'land', transform: RelationToUuid::class)]
    public ?Uuid $land = null;

    #[Map(source: 'person', transform: [PersonName::class, 'givenName'])]
    public ?string $personGivenName = null;

    #[Map(source: 'person', transform: [PersonName::class, 'familyName'])]
    public ?string $personFamilyName = null;

    #[Map(source: 'landMemberSetting', transform: RelationToUuid::class)]
    public ?Uuid $landMemberSetting = null;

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

    /**
     * Every permission the member's roles grant (an owner may do anything, whatever its roles).
     *
     * @var list<string>
     */
    public array $permissions = [];
}
