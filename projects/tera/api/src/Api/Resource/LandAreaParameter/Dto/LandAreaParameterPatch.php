<?php

namespace App\Api\Resource\LandAreaParameter\Dto;

use App\Entity\LandAreaParameter;
use Symfony\Component\ObjectMapper\Attribute\Map;

/**
 * Body of PATCH /api/land_area_parameters/{uuid} (merge-patch).
 */
#[Map(target: LandAreaParameter::class)]
final class LandAreaParameterPatch
{
    public bool $aboveGround;

    public ?int $width;

    public ?int $length;
}
