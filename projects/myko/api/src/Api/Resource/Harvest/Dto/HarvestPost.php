<?php

namespace App\Api\Resource\Harvest\Dto;

use App\Entity\Harvest;
use App\Validator\MushroomLogOfCurrentPerson;
use Lychen\Api\Transform\UuidToEntity;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Serializer\Attribute\Context;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of POST /api/harvests. The log takes its uuid, and must be one of the current person's.
 * The weight (1 g to 1 t) and the date (not in the future) are checked on the entity, once mapped;
 * the log's state (not prepared, not retired) by HarvestPostProcessor.
 */
#[Map(target: Harvest::class)]
final class HarvestPost
{
    #[Assert\NotNull]
    #[MushroomLogOfCurrentPerson]
    #[Map(transform: UuidToEntity::class)]
    public Uuid $mushroomLog;

    // A day (YYYY-MM-DD): a time or a timezone is a 422.
    #[Assert\NotNull]
    #[Context([DateTimeNormalizer::FORMAT_KEY => '!Y-m-d'])]
    public \DateTimeImmutable $harvestedAt;

    #[Assert\NotNull]
    public int $weightGrams;

    public ?string $notes = null;
}
