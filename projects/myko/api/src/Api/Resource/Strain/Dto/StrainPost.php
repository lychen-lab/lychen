<?php

namespace App\Api\Resource\Strain\Dto;

use App\Entity\Strain;
use Lychen\Api\Transform\UuidToEntity;
use Lychen\Api\Validator\UuidExists;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of POST /api/strains. The fungus species takes its uuid: #[UuidExists] checks it exists
 * (422 otherwise) and UuidToEntity resolves it into the entity to link, as Flora's SeedLotPost.
 */
#[Map(target: Strain::class)]
final class StrainPost
{
    #[Assert\NotNull]
    #[UuidExists]
    #[Map(transform: UuidToEntity::class)]
    public Uuid $fungusSpecies;

    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    public string $name;

    #[Assert\Length(max: 255)]
    public ?string $supplier = null;

    public ?string $notes = null;
}
