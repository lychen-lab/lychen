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
 * Body of PATCH /api/mushroom_logs/{uuid} (application/merge-patch+json).
 *
 * As ZonePatch, the properties are left uninitialized so that only the fields sent are mapped:
 * the required ones ($zone, $label) reject null, the nullable ones accept it to clear the field.
 */
#[Map(target: MushroomLog::class)]
final class MushroomLogPatch
{
    #[ZoneOfCurrentPerson]
    #[Map(transform: UuidToEntity::class)]
    public Uuid $zone;

    #[Assert\NotBlank(allowNull: true)]
    #[Assert\Length(max: 255)]
    public string $label;

    #[UuidExists]
    #[Map(transform: UuidToEntity::class)]
    public ?Uuid $woodSpecies;

    #[Context([DateTimeNormalizer::FORMAT_KEY => '!Y-m-d'])]
    public ?\DateTimeImmutable $cutAt;

    #[Assert\Range(min: 1, max: 10000)]
    public ?int $diameterCm;

    #[Assert\Range(min: 1, max: 10000)]
    public ?int $lengthCm;

    public ?string $notes;
}
