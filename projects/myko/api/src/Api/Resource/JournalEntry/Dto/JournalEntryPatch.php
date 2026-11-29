<?php

namespace App\Api\Resource\JournalEntry\Dto;

use ApiPlatform\Metadata\ApiProperty;
use App\Entity\JournalEntry;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of PATCH /api/journal_entries/{uuid} (application/merge-patch+json). The log of an entry
 * is not an input: it stays in its log, and a `mushroomLog` in the body is ignored. Nor is the
 * kind, which would let a state change become a note: a body with a `kind` is a 422 and never
 * mapped.
 *
 * As MushroomLogPatch, the properties are left uninitialized so that only the fields sent are
 * mapped: the required one rejects null, the nullable one accepts it to clear the field.
 */
#[Map(target: JournalEntry::class)]
final class JournalEntryPatch
{
    public \DateTimeImmutable $occurredAt;

    public ?string $text;

    #[ApiProperty(description: 'Never accepted: the kind of an entry cannot be changed (422).')]
    #[Map(if: false)]
    #[Assert\IsNull(message: 'The kind of an entry cannot be changed.')]
    public ?string $kind;
}
