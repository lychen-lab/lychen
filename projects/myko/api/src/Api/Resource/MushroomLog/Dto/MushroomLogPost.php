<?php

namespace App\Api\Resource\MushroomLog\Dto;

use App\Entity\MushroomLog;
use App\Validator\ZoneOfCurrentPerson;
use Lychen\Api\Transform\UuidToEntity;
use Lychen\Api\Validator\UuidExists;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Serializer\Attribute\Context;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of POST /api/mushroom_logs. The zone and the wood species take their uuid, as Strain's
 * species. The zone must be one of the current person's. The state is not an input: a log
 * starts prepared. The label's uniqueness is checked on the entity (UniqueEntity), once mapped.
 */
#[Map(target: MushroomLog::class)]
final class MushroomLogPost
{
    #[Assert\NotNull]
    #[ZoneOfCurrentPerson]
    #[Map(transform: UuidToEntity::class)]
    public Uuid $zone;

    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    public string $label;

    #[UuidExists]
    #[Map(transform: UuidToEntity::class)]
    public ?Uuid $woodSpecies = null;

    // A day (YYYY-MM-DD): a time or a timezone is a 422.
    #[Context([DateTimeNormalizer::FORMAT_KEY => '!Y-m-d'])]
    public ?\DateTimeImmutable $cutAt = null;

    #[Assert\Range(min: 1, max: 10000)]
    public ?int $diameterCm = null;

    #[Assert\Range(min: 1, max: 10000)]
    public ?int $lengthCm = null;

    public ?string $notes = null;
}
