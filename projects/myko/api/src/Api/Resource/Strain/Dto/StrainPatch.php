<?php

namespace App\Api\Resource\Strain\Dto;

use App\Entity\Strain;
use Lychen\Api\Transform\UuidToEntity;
use Lychen\Api\Validator\UuidExists;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of PATCH /api/strains/{uuid} (application/merge-patch+json).
 *
 * As ZonePatch, the properties are left uninitialized so that only the fields sent are
 * mapped. $fungusSpecies takes a uuid like on POST (null is a 422: it is required).
 */
#[Map(target: Strain::class)]
final class StrainPatch
{
    #[UuidExists]
    #[Map(transform: UuidToEntity::class)]
    public Uuid $fungusSpecies;

    #[Assert\NotBlank(allowNull: true)]
    #[Assert\Length(max: 255)]
    public string $name;

    #[Assert\Length(max: 255)]
    public ?string $supplier;

    public ?string $notes;
}
