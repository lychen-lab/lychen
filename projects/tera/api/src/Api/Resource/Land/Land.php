<?php

namespace App\Api\Resource\Land;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Api\Resource\Land\Dto\LandPatch;
use App\Api\Resource\Land\Dto\LandPost;
use App\Api\Security\Subject;
use App\Entity\Land as LandEntity;
use App\Security\Voter\LandVoter;
use Lychen\Api\Trait\CreatedAtProperty;
use Lychen\Api\Trait\UpdatedAtProperty;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Lychen\Api\Transform\RelationToUuid;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;

/**
 * A land and its members. LandExtension keeps a person's collection to the lands they are a
 * member of; LandVoter decides on each land.
 */
#[ApiResource(
    stateOptions: new Options(entityClass: LandEntity::class),
)]
#[Get(security: "is_granted('".LandVoter::GET."', ".Subject::ENTITY.')')]
#[GetCollection(security: "is_granted('".LandVoter::COLLECTION."')")]
#[Post(input: LandPost::class, collectDenormalizationErrors: true, security: "is_granted('".LandVoter::POST."')")]
#[Patch(input: LandPatch::class, collectDenormalizationErrors: true, security: "is_granted('".LandVoter::PATCH."', ".Subject::ENTITY.')')]
#[Delete(map: false, security: "is_granted('".LandVoter::DELETE."', ".Subject::ENTITY.')')]
#[Map(source: LandEntity::class)]
final class Land
{
    use UuidIdentifierProperty;
    use CreatedAtProperty;
    use UpdatedAtProperty;

    public ?string $name = null;

    public ?int $surface = null;

    public ?int $altitude = null;

    #[Map(source: 'landSetting', transform: RelationToUuid::class)]
    public ?Uuid $landSetting = null;

    /**
     * @var list<Uuid>
     */
    #[Map(source: 'landMembers', transform: RelationToUuid::class)]
    public array $landMembers = [];

    /**
     * @var list<Uuid>
     */
    #[Map(source: 'landAreas', transform: RelationToUuid::class)]
    public array $landAreas = [];
}
