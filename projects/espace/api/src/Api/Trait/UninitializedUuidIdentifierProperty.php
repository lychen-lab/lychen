<?php

namespace App\Api\Trait;

use ApiPlatform\Metadata\ApiProperty;
use Symfony\Component\Uid\Uuid;

/**
 * The identifier of an espace resource class or DTO, like Lychen\Api\Trait\UuidIdentifierProperty
 * but left uninitialized instead of null: the object mapper skips an uninitialized property, so a
 * POST or PATCH input never passes a null uuid to its entity's setUuid().
 */
trait UninitializedUuidIdentifierProperty
{
    #[ApiProperty(identifier: true)]
    public ?Uuid $uuid;
}
