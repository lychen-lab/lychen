<?php

namespace App\Api\Resource\AreaActivity\Dto;

use App\Api\Trait\UninitializedUuidIdentifierProperty;
use App\Entity\AreaActivity;
use Symfony\Component\ObjectMapper\Attribute\Map;

#[Map(target: AreaActivity::class)]
final class AreaActivityPatch
{
    use UninitializedUuidIdentifierProperty;

    public ?string $code;
}
