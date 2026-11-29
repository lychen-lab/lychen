<?php

namespace App\Api\Resource\Zone\Dto;

use App\Entity\Zone;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of POST /api/zones. The object mapper creates the entity and copies the properties
 * sharing a name with it (through its setters).
 */
#[Map(target: Zone::class)]
final class ZonePost
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    public string $name;

    public ?string $description = null;
}
