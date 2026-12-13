<?php

namespace App\Api\Resource\PersonApiKey;

use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use App\Api\Resource\PersonApiKey\Dto\PersonApiKeyPost;
use App\Api\Security\Subject;
use App\Entity\PersonApiKey as PersonApiKeyEntity;
use App\Security\Constant\PersonPermission;
use App\Security\Voter\PersonApiKeyVoter;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Symfony\Component\ObjectMapper\Attribute\Map;

/**
 * An API key acting for the person who created it (PersonApiKeyLinkOwnerListener), with some
 * of their permissions (PersonPermission).
 */
#[ApiResource(
    stateOptions: new Options(entityClass: PersonApiKeyEntity::class),
)]
#[Get(security: "is_granted('".PersonApiKeyVoter::GET."', ".Subject::ENTITY.')')]
#[GetCollection(security: "is_granted('".PersonApiKeyVoter::COLLECTION."')")]
#[Post(input: PersonApiKeyPost::class, collectDenormalizationErrors: true, security: "is_granted('".PersonApiKeyVoter::POST."')")]
#[Delete(map: false, security: "is_granted('".PersonApiKeyVoter::DELETE."', ".Subject::ENTITY.')')]
#[Map(source: PersonApiKeyEntity::class)]
final class PersonApiKey
{
    use UuidIdentifierProperty;

    public ?string $name = null;

    /**
     * @var list<string>
     */
    #[ApiProperty(schema: ['type' => 'array', 'items' => ['type' => 'string', 'enum' => PersonPermission::ALL]])]
    public array $permissions = [];

    public ?\DateTimeInterface $lastUsedDate = null;

    public ?\DateTimeImmutable $expirationDate = null;

    /**
     * The key to send as a Bearer token: given once, in the answer of its creation, null afterwards.
     */
    public ?string $token = null;
}
