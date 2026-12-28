<?php

namespace App\Api\Resource\AreaMatchMessage;

use ApiPlatform\Doctrine\Orm\Filter\ExactFilter;
use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\QueryParameter;
use App\Api\Trait\UninitializedUuidIdentifierProperty;
use App\Api\Transform\AreaMatchFields;
use App\Api\Transform\CurrentParty;
use App\Doctrine\Filter\ChronologicalOrderFilter;
use App\Entity\AreaMatchMessage as AreaMatchMessageEntity;
use Lychen\Api\Trait\CreatedAtProperty;
use Symfony\Component\ObjectMapper\Attribute\Map;

/**
 * A message of an accepted contact, which its two parties only read (AreaMatchPartyExtension:
 * 404 for anyone else). Written through `POST /api/area_matches/{uuid}/messages`; a contact's
 * messages are `GET /api/area_match_messages?match=<uuid>`, oldest first (`order[createdAt]=desc`:
 * newest first), 30 a page.
 *
 * Keep this the only class mapped from the AreaMatchMessage entity.
 */
#[ApiResource(
    stateOptions: new Options(entityClass: AreaMatchMessageEntity::class),
    paginationItemsPerPage: 30,
    paginationMaximumItemsPerPage: 100,
)]
#[Get]
#[GetCollection(
    order: ['createdAt' => 'ASC', 'id' => 'ASC'],
    parameters: [
        'match' => new QueryParameter(
            schema: ['type' => 'string', 'format' => 'uuid'],
            filter: new ExactFilter(),
            property: 'match.uuid',
            required: true,
            description: 'The contact whose messages to list',
        ),
        'order[createdAt]' => new QueryParameter(
            schema: ['type' => 'string', 'enum' => ['asc', 'desc']],
            filter: ChronologicalOrderFilter::class,
            description: 'desc: the newest first, for a conversation that loads its older messages page after page',
        ),
    ],
)]
#[Map(source: AreaMatchMessageEntity::class)]
final class AreaMatchMessage
{
    use UninitializedUuidIdentifierProperty;
    use CreatedAtProperty;

    #[Map(source: 'match', transform: [AreaMatchFields::class, 'uuidOf'])]
    public ?string $matchId = null;

    /** Plain text: show it as text, never as HTML. */
    public ?string $content = null;

    /** When the other party read it. */
    public ?\DateTimeImmutable $readAt = null;

    #[Map(source: 'author', transform: [AreaMatchFields::class, 'givenName'])]
    public ?string $authorFirstName = null;

    /** Whether the user wrote it. */
    #[Map(source: 'content', transform: CurrentParty::class)]
    public ?bool $mine = null;
}
