<?php

namespace App\Api\Resource\Harvest\Dto;

use App\Entity\Harvest;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Serializer\Attribute\Context;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;

/**
 * Body of PATCH /api/harvests/{uuid} (application/merge-patch+json). The log of a harvest is not
 * an input: it stays on its log, and a `mushroomLog` in the body is ignored. The other fields
 * can always be changed, whatever the log's state.
 *
 * As MushroomLogPatch, the properties are left uninitialized so that only the fields sent are
 * mapped: the required ones reject null, the nullable one accepts it to clear the field.
 */
#[Map(target: Harvest::class)]
final class HarvestPatch
{
    #[Context([DateTimeNormalizer::FORMAT_KEY => '!Y-m-d'])]
    public \DateTimeImmutable $harvestedAt;

    public int $weightGrams;

    public ?string $notes;
}
