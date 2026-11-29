<?php

namespace App\Api\Resource\JournalEntry\Dto;

use App\Entity\JournalEntry;
use App\Validator\MushroomLogOfCurrentPerson;
use Lychen\Api\Transform\UuidToEntity;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of POST /api/journal_entries. The log takes its uuid, and must be one of the current
 * person's. `occurredAt` is now when it is not sent. The kind (a state change is not allowed)
 * and the text (required for a note or an observation) are checked on the entity, once mapped.
 */
#[Map(target: JournalEntry::class)]
final class JournalEntryPost
{
    #[Assert\NotNull]
    #[MushroomLogOfCurrentPerson]
    #[Map(transform: UuidToEntity::class)]
    public Uuid $mushroomLog;

    public \DateTimeImmutable $occurredAt;

    #[Assert\NotBlank]
    public string $kind;

    public ?string $text = null;

    public function __construct()
    {
        $this->occurredAt = new \DateTimeImmutable();
    }
}
