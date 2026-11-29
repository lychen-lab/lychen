<?php

namespace App\Api\Resource\LandGreenhouseParameter\Dto;

use App\Entity\LandGreenhouseParameter;
use Symfony\Component\ObjectMapper\Attribute\Map;

/**
 * Body of PATCH /api/land_greenhouse_parameters/{uuid}: no field can be changed yet.
 */
#[Map(target: LandGreenhouseParameter::class)]
final class LandGreenhouseParameterPatch
{
}
