<?php

namespace App\Api\Resource\Inoculation\Dto;

use App\Entity\Inoculation;
use App\Validator\MushroomLogOfCurrentPerson;
use App\Validator\StrainOfCurrentPerson;
use Lychen\Api\Transform\UuidToEntity;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Serializer\Attribute\Context;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of POST /api/inoculations. The log and the strain take their uuid, and must both be the
 * current person's. The method, the quantity, the date (not in the future) and the one
 * inoculation per log are checked on the entity, once mapped; the log's state (prepared) by
 * InoculationPostProcessor.
 */
#[Map(target: Inoculation::class)]
final class InoculationPost
{
    #[Assert\NotNull]
    #[MushroomLogOfCurrentPerson]
    #[Map(transform: UuidToEntity::class)]
    public Uuid $mushroomLog;

    #[Assert\NotNull]
    #[StrainOfCurrentPerson]
    #[Map(transform: UuidToEntity::class)]
    public Uuid $strain;

    // A day (YYYY-MM-DD): a time or a timezone is a 422.
    #[Assert\NotNull]
    #[Context([DateTimeNormalizer::FORMAT_KEY => '!Y-m-d'])]
    public \DateTimeImmutable $inoculatedAt;

    #[Assert\NotBlank]
    public string $method;

    public ?int $quantity = null;

    public ?string $notes = null;
}
