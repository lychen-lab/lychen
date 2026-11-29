<?php

namespace App\Api\Resource\JournalEntry\Dto;

use App\Entity\JournalEntry;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of PATCH /api/journal_entries/{uuid} (application/merge-patch+json). The log of an entry
 * is not an input: an entry stays in its log.
 *
 * As MushroomLogPatch, the properties are left uninitialized so that only the fields sent are
 * mapped: the required ones reject null, the nullable one accepts it to clear the field.
 */
#[Map(target: JournalEntry::class)]
final class JournalEntryPatch
{
    public \DateTimeImmutable $occurredAt;

    #[Assert\NotBlank(allowNull: true)]
    public string $kind;

    public ?string $text;
}
