<?php

namespace App\Api\Resource\Land\Dto;

use App\Entity\Land;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Body of POST /api/lands. Its creator becomes its owner (LandLinkOwnerListener).
 */
#[Map(target: Land::class)]
final class LandPost
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    public string $name;

    #[Assert\GreaterThanOrEqual(0)]
    public ?int $surface = null;

    public ?int $altitude = 1;
}
