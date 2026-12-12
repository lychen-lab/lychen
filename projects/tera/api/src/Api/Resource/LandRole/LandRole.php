<?php

namespace App\Api\Resource\LandRole;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\QueryParameter;
use App\Api\Resource\LandRole\Dto\LandRolePatch;
use App\Api\Resource\LandRole\Dto\LandRolePost;
use App\Api\Security\Subject;
use App\Entity\LandRole as LandRoleEntity;
use App\Filter\LandFilter;
use App\Security\Constant\LandMemberPermission;
use App\Security\Voter\LandRoleVoter;
use Lychen\Api\Trait\CreatedAtProperty;
use Lychen\Api\Trait\UpdatedAtProperty;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Lychen\Api\Transform\RelationToUuid;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;

/**
 * A role of a land: the permissions its members get (LandMemberPermission), ordered by position.
 */
#[ApiResource(
    stateOptions: new Options(entityClass: LandRoleEntity::class),
)]
#[Get(security: "is_granted('".LandRoleVoter::GET."', ".Subject::ENTITY.')')]
#[GetCollection(
    security: "is_granted('".LandRoleVoter::COLLECTION."')",
    parameters: [
        'land' => new QueryParameter(key: 'land', filter: LandFilter::class),
        'order[:property]' => new QueryParameter(filter: 'land_role.order_filter'),
    ],
)]
#[Post(input: LandRolePost::class, collectDenormalizationErrors: true, securityPostDenormalize: "is_granted('".LandRoleVoter::POST."', object)")]
#[Patch(input: LandRolePatch::class, collectDenormalizationErrors: true, security: "is_granted('".LandRoleVoter::PATCH."', ".Subject::ENTITY.')')]
#[Delete(map: false, security: "is_granted('".LandRoleVoter::DELETE."', ".Subject::ENTITY.')')]
#[Map(source: LandRoleEntity::class)]
final class LandRole
{
    use UuidIdentifierProperty;
    use CreatedAtProperty;
    use UpdatedAtProperty;

    public ?string $name = null;

    public ?int $position = null;

    /**
     * @var list<string>
     */
    #[ApiProperty(schema: ['type' => 'array', 'items' => ['type' => 'string', 'enum' => LandMemberPermission::ALL]])]
    public ?array $permissions = null;

    #[Map(source: 'land', transform: RelationToUuid::class)]
    public ?Uuid $land = null;

    /**
     * @var list<Uuid>
     */
    #[Map(source: 'landMembers', transform: RelationToUuid::class)]
    public array $landMembers = [];
}
