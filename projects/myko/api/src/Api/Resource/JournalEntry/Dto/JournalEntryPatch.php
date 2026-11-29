<?php

namespace App\Api\Resource\JournalEntry\Dto;

use App\Entity\JournalEntry;
use Symfony\Component\ObjectMapper\Attribute\Map;

/**
 * Body of PATCH /api/journal_entries/{uuid} (application/merge-patch+json). The log and the kind
 * of an entry are not inputs: an entry stays in its log and keeps its kind, which is also what
 * keeps a state change from becoming a note.
 *
 * As MushroomLogPatch, the properties are left uninitialized so that only the fields sent are
 * mapped: the required one rejects null, the nullable one accepts it to clear the field.
 */
#[Map(target: JournalEntry::class)]
final class JournalEntryPatch
{
    public \DateTimeImmutable $occurredAt;

    public ?string $text;
}
