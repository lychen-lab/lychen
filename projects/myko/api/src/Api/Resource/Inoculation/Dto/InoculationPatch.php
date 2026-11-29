<?php

namespace App\Api\Resource\Inoculation\Dto;

use App\Entity\Inoculation;
use App\Validator\StrainOfCurrentPerson;
use Lychen\Api\Transform\UuidToEntity;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Serializer\Attribute\Context;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;
use Symfony\Component\Uid\Uuid;

/**
 * Body of PATCH /api/inoculations/{uuid} (application/merge-patch+json). The log of an
 * inoculation is not an input: it stays on its log, and a `mushroomLog` in the body is ignored.
 * The other fields can always be changed, whatever the log's state.
 *
 * As MushroomLogPatch, the properties are left uninitialized so that only the fields sent are
 * mapped: the required ones reject null, the nullable ones accept it to clear the field.
 */
#[Map(target: Inoculation::class)]
final class InoculationPatch
{
    #[StrainOfCurrentPerson]
    #[Map(transform: UuidToEntity::class)]
    public Uuid $strain;

    #[Context([DateTimeNormalizer::FORMAT_KEY => '!Y-m-d'])]
    public \DateTimeImmutable $inoculatedAt;

    public string $method;

    public ?int $quantity;

    public ?string $notes;
}
