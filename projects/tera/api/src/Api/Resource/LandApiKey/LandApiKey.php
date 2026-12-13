<?php

namespace App\Api\Resource\LandApiKey;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\QueryParameter;
use App\Api\Resource\LandApiKey\Dto\LandApiKeyPost;
use App\Api\Security\Subject;
use App\Entity\LandApiKey as LandApiKeyEntity;
use App\Filter\LandFilter;
use App\Security\Constant\LandMemberPermission;
use App\Security\Voter\LandApiKeyVoter;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Lychen\Api\Transform\RelationToUuid;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;

/**
 * An API key acting for a land, with some of the permissions a member may hold there
 * (LandMemberPermission).
 */
#[ApiResource(
    stateOptions: new Options(entityClass: LandApiKeyEntity::class),
)]
#[Get(security: "is_granted('".LandApiKeyVoter::GET."', ".Subject::ENTITY.')')]
#[GetCollection(
    security: "is_granted('".LandApiKeyVoter::COLLECTION."')",
    parameters: [
        'land' => new QueryParameter(key: 'land', filter: LandFilter::class),
    ],
)]
#[Post(input: LandApiKeyPost::class, collectDenormalizationErrors: true, securityPostDenormalize: "is_granted('".LandApiKeyVoter::POST."', object)")]
#[Delete(map: false, security: "is_granted('".LandApiKeyVoter::DELETE."', ".Subject::ENTITY.')')]
#[Map(source: LandApiKeyEntity::class)]
final class LandApiKey
{
    use UuidIdentifierProperty;

    public ?string $name = null;

    #[Map(source: 'land', transform: RelationToUuid::class)]
    public ?Uuid $land = null;

    /**
     * @var list<string>
     */
    #[ApiProperty(schema: ['type' => 'array', 'items' => ['type' => 'string', 'enum' => LandMemberPermission::ALL]])]
    public array $permissions = [];

    public ?\DateTimeInterface $lastUsedDate = null;

    public ?\DateTimeImmutable $expirationDate = null;

    /**
     * The key to send as a Bearer token: given once, in the answer of its creation, null afterwards.
     */
    public ?string $token = null;
}
