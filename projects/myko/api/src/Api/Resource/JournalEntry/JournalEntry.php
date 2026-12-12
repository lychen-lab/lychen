<?php

namespace App\Api\Resource\JournalEntry;

use ApiPlatform\Doctrine\Orm\Filter\ExactFilter;
use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\QueryParameter;
use App\Api\Resource\JournalEntry\Dto\JournalEntryPatch;
use App\Api\Resource\JournalEntry\Dto\JournalEntryPost;
use App\Api\State\JournalEntryDeleteProcessor;
use App\Entity\JournalEntry as JournalEntryEntity;
use Lychen\Api\Trait\CreatedAtProperty;
use Lychen\Api\Trait\UpdatedAtProperty;
use Lychen\Api\Trait\UuidIdentifierProperty;
use Lychen\Api\Transform\RelationToUuid;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * The API representation of a JournalEntry entity.
 *
 * An entry belongs to the owner of its log's zone: a person only reaches the entries of their
 * own logs (MushroomLogChildOwnerExtension), another person's entry answers 404. The log is
 * exposed and written by uuid, and neither it nor the kind can be changed once the entry is
 * created. A `state_change` entry is read-only: it can be neither created, changed nor deleted
 * (JournalEntryDeleteProcessor for the deletion).
 */
#[ApiResource(
    stateOptions: new Options(entityClass: JournalEntryEntity::class),
    // Two entries of the same second come the latest created first.
    order: ['occurredAt' => 'DESC', 'id' => 'DESC'],
)]
#[Get]
#[GetCollection(
    parameters: [
        // An empty value is not ignored by ExactFilter: without NotBlank it reaches the database.
        'mushroomLog' => new QueryParameter(
            filter: new ExactFilter(),
            property: 'mushroomLog.uuid',
            constraints: [new Assert\NotBlank(allowNull: true), new Assert\Uuid()],
            description: 'Filter by mushroom log uuid',
        ),
        'kind' => new QueryParameter(filter: new ExactFilter(), property: 'kind', description: 'Filter by kind'),
    ],
)]
#[Post(input: JournalEntryPost::class, collectDenormalizationErrors: true)]
#[Patch(input: JournalEntryPatch::class, collectDenormalizationErrors: true)]
// A deletion needs no representation: skip mapping the entity to the resource and back.
#[Delete(map: false, processor: JournalEntryDeleteProcessor::class)]
#[Map(source: JournalEntryEntity::class)]
final class JournalEntry
{
    use UuidIdentifierProperty;
    use CreatedAtProperty;
    use UpdatedAtProperty;

    /**
     * ManyToOne: the uuid of the entry's mushroom log.
     */
    #[Map(source: 'mushroomLog', transform: RelationToUuid::class)]
    public ?Uuid $mushroomLog = null;

    // Sent with its offset (2026-03-12T10:00:00+01:00), stored as an instant: read back in the
    // database's time zone.
    public ?\DateTimeImmutable $occurredAt = null;

    public ?string $kind = null;

    public ?string $text = null;
}
