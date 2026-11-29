<?php

namespace App\Api\Resource\Land\Dto;

use App\Entity\Land;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of PATCH /api/lands/{uuid} (application/merge-patch+json).
 *
 * Properties are left uninitialized: the object mapper skips the ones the client did not send,
 * which gives merge-patch semantics.
 */
#[Map(target: Land::class)]
final class LandPatch
{
    #[Assert\NotBlank(allowNull: true)]
    #[Assert\Length(max: 255)]
    public string $name;

    #[Assert\GreaterThanOrEqual(0)]
    public ?int $surface;

    public ?int $altitude;
}
